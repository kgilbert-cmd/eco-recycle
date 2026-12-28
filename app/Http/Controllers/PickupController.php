<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Mail\PickupRescheduledMail;
use Illuminate\Support\Facades\Mail;

class PickupController extends Controller
{
    // 1. Menampilkan daftar pengajuan sampah milik Warga yang sedang login
    public function index()
    {
        $pickups = Auth::user()->pickups()->latest()->get();
        return view('pickups.index', compact('pickups'));
    }

    // 2. Menampilkan form pengajuan setor sampah baru untuk Warga
    public function create()
    {
        return view('pickups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'waste_type'       => 'required|string|max:255',
            'estimated_weight' => 'required|numeric|min:0.1',
            'address'          => 'required|string',
            'notes'            => 'nullable|string',
            'pickup_date'      => 'required|date|after_or_equal:today',
            'is_recurring'     => 'nullable|boolean',
            'recurring_days'   => 'nullable|array',
            'recurring_days.*' => 'integer|between:1,7',
        ]);

        $isRecurring = $request->boolean('is_recurring');
        $recurringDays = ($isRecurring && !empty($request->recurring_days) && $request->recurring_mode !== 'daily')
            ? array_map('intval', $request->recurring_days)
            : null;

        $userId = auth()->id();
        $startDate = Carbon::parse($request->pickup_date ?? now()->toDateString());
        $session = $request->session ?? 'Sesi Pagi';
        $newWeight = (float) $request->estimated_weight;

        // 1. Kumpulkan semua tanggal yang akan dijadwalkan
        $datesToCreate = [];

        if ($isRecurring) {
            // Generate jadwal rutin untuk 30 hari ke depan dari tanggal mulai
            $endDate = $startDate->copy()->addDays(30);

            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                // dayOfWeekIso: 1 = Senin ... 7 = Minggu (sesuai validasi between:1,7 kamu)
                if ($recurringDays === null || in_array($date->dayOfWeekIso, $recurringDays)) {
                    $datesToCreate[] = $date->toDateString();
                }
            }
        } else {
            // Jika bukan rutin, hanya 1 tanggal
            $datesToCreate[] = $startDate->toDateString();
        }

        // 2. Cek batas maksimal 20 kg untuk SETIAP tanggal yang akan dibuat
        foreach ($datesToCreate as $tgl) {
            $alreadyExists = Pickup::where('user_id', $userId)
                ->whereDate('pickup_date', $tgl)
                ->where('notes', 'like', "%{$session}%")
                ->whereNotIn('status', ['dibatalkan', 'cancelled', 'ditolak', 'rejected'])
                ->exists();

            if ($alreadyExists) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'pickup_date' => "Anda sudah memiliki jadwal penjemputan {$session} pada tanggal {$tgl}."
                    ]);
            }

            $existingWeight = Pickup::where('user_id', $userId)
                ->whereDate('pickup_date', $tgl)
                ->where('notes', 'like', "%{$session}%")
                ->whereNotIn('status', ['dibatalkan', 'cancelled', 'ditolak', 'rejected'])
                ->sum('estimated_weight');

            if (($existingWeight + $newWeight) > 20) {
                $sisa = max(0, 20 - $existingWeight);
                return back()
                    ->withInput()
                    ->withErrors([
                        'estimated_weight' => "Kuota penjemputan {$session} pada tanggal {$tgl} melebihi batas 20 kg. Sisa kuota di tanggal tersebut: {$sisa} kg."
                    ]);
            }
        }

        // 3. Simpan semua jadwal ke database
        foreach ($datesToCreate as $tgl) {
            Pickup::create([
                'user_id'          => Auth::id(),
                'waste_type'       => $request->waste_type,
                'estimated_weight' => $newWeight,
                'address'          => $request->address,
                'notes'            => $request->notes,
                'status'           => 'pending',
                'pickup_date'      => $tgl,
                'is_recurring'     => $isRecurring,
                'recurring_days'   => $recurringDays,
                'skipped_dates'    => [],
            ]);
        }

        $jumlah = count($datesToCreate);
        $pesan = $isRecurring
            ? "Berhasil menjadwalkan {$jumlah} penjemputan rutin untuk 30 hari ke depan!"
            : "Pengajuan setor sampah berhasil dikirim!";

        return redirect()->route('pickups.index')->with('success', $pesan);
    }

    // 4. Menampilkan daftar seluruh antrean pengajuan sampah untuk Mitra Kurir
    public function kurirIndex()
    {
        $pickups = Pickup::with('user')->latest()->get();
        return view('kurir.pickups', compact('pickups'));
    }

    // 5. Mengubah status pengajuan sampah oleh Mitra Kurir (dan Admin Override)
    public function updateStatus(Request $request, Pickup $pickup)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,dibatalkan',
        ]);

        // Simpan status lama SEBELUM di-update
        $oldStatus = $pickup->status;

        $pickup->update([
            'status' => $request->status,
        ]);

        // Tambahkan poin HANYA jika status berubah ke 'selesai' dari status sebelumnya (cegah dobel tambah poin)
        if ($request->status === 'selesai' && !in_array($oldStatus, ['selesai', 'completed'])) {
            $user = $pickup->user;
            if ($user) {
                $rate = 400;
                $type = strtolower($pickup->waste_type ?? '');
                if (str_contains($type, 'logam')) {
                    $rate = 800;
                } elseif (str_contains($type, 'plastik')) {
                    $rate = 500;
                } elseif (str_contains($type, 'kaca')) {
                    $rate = 400;
                } elseif (str_contains($type, 'kertas')) {
                    $rate = 300;
                }

                $earnedPoints = (int) round($pickup->estimated_weight * $rate);
                $user->increment('points', $earnedPoints);
                $user->increment('total_points', $earnedPoints);
            }
        }

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }

    // 6. Halaman Admin: Permintaan Sampah (Pickup dibagi 5 kurir + Drop-off)
    public function adminIndex()
    {
        $allRequests = Pickup::with('user')->latest()->get();

        // Pisahkan Drop-off dan Pickup berdasarkan teks di 'notes' atau 'address' (karena belum ada kolom service_type)
        $dropoffs = $allRequests->filter(function ($p) {
            $text = strtolower(($p->notes ?? '') . ' ' . ($p->address ?? ''));
            return str_contains($text, 'drop') || str_contains($text, 'antar sendiri') || str_contains($text, 'eco-hub');
        })->values();

        $allPickups = $allRequests->reject(function ($p) use ($dropoffs) {
            return $dropoffs->contains('id', $p->id);
        })->values();

        // Kelompokkan Pickup ke 5 Kurir / Wilayah Surabaya
        $kurirZones = [
            'Surabaya Pusat'   => $allPickups->filter(fn($p) => str_contains(strtolower($p->address ?? ''), 'pusat')),
            'Surabaya Timur'   => $allPickups->filter(fn($p) => str_contains(strtolower($p->address ?? ''), 'timur')),
            'Surabaya Barat'   => $allPickups->filter(fn($p) => str_contains(strtolower($p->address ?? ''), 'barat')),
            'Surabaya Selatan' => $allPickups->filter(fn($p) => str_contains(strtolower($p->address ?? ''), 'selatan')),
            'Surabaya Utara'   => $allPickups->filter(fn($p) => str_contains(strtolower($p->address ?? ''), 'utara')),
        ];

        // Sesuaikan 'admin.pickups.index' dengan nama file Blade admin kamu
        return view('admin.pickups.index', compact('dropoffs', 'allPickups', 'kurirZones'));
    }

    // 7. Admin: Input Setor Sampah Drop-off Mendadak (langsung selesai & poin masuk ke customer)
    public function adminStoreDropoff(Request $request)
    {
        $request->validate([
            'customer_name'      => 'required|string|max:255',
            'items'              => 'required|array|min:1',
            'items.*.waste_type' => 'required|string|max:255',
            'items.*.weight'     => 'required|numeric|min:0.1',
            'hub_location'       => 'required|string|max:255',
            'notes'              => 'nullable|string',
        ]);

        $rawName = trim($request->customer_name);
        $user = null;
        if (preg_match('/\(([^)]+@[^)]+)\)$/', $rawName, $matches)) {
            $user = \App\Models\User::where('email', $matches[1])->first();
        }
        if (!$user) {
            $user = \App\Models\User::where('name', $rawName)->first();
        }

        // Gabungkan semua jenis sampah & total berat
        $types = [];
        $totalWeight = 0;
        $totalPoints = 0;

        foreach ($request->items as $item) {
            $type = $item['waste_type'];
            $weight = (float) $item['weight'];
            $types[] = $type . ' (' . $weight . ' kg)';
            $totalWeight += $weight;

            $rate = 400;
            $typeLower = strtolower($type);
            if (str_contains($typeLower, 'logam')) {
                $rate = 800;
            } elseif (str_contains($typeLower, 'plastik')) {
                $rate = 500;
            } elseif (str_contains($typeLower, 'kaca')) {
                $rate = 400;
            } elseif (str_contains($typeLower, 'kertas')) {
                $rate = 300;
            }
            $totalPoints += (int) round($weight * $rate);
        }

        $wasteLabel = count($types) > 1
            ? 'Campuran (' . implode(', ', array_map(fn($i) => $i['waste_type'], $request->items)) . ')'
            : $request->items[0]['waste_type'];

        $notes = ($request->notes ? $request->notes . ' | ' : '') . 'Detail: ' . implode(', ', $types);
        if (!$user) {
            $notes .= ' | Tamu: ' . $rawName;
        }

        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $notes = $request->notes ?? '';
        $address = $request->address;

        // 1. Jika ada GPS dari klik peta, pastikan format GPS:lat,lng masuk ke notes
        if ($lat && $lng && !str_contains($notes, 'GPS:')) {
            $notes = trim($notes . " | GPS:{$lat},{$lng}");
        }

        // 2. Tentukan zona Surabaya otomatis dari koordinat GPS
        if ($lat && $lng) {
            $lat = (float) $lat;
            $lng = (float) $lng;

            if ($lng < 112.695) {
                $autoZone = 'Surabaya Barat';
            } elseif ($lat > -7.245) {
                $autoZone = 'Surabaya Utara';
            } elseif ($lng > 112.760) {
                $autoZone = 'Surabaya Timur';
            } elseif ($lat < -7.295) {
                $autoZone = 'Surabaya Selatan';
            } else {
                $autoZone = 'Surabaya Pusat';
            }

            // Tempelkan otomatis ke address jika belum ada tulisan zonanya
            if (!str_contains(strtolower($address), strtolower($autoZone))) {
                $address = trim($address) . ', ' . $autoZone;
            }
        }

        Pickup::create([
            'user_id'          => $user ? $user->id : auth()->id(),
            'waste_type'       => $wasteLabel,
            'estimated_weight' => $totalWeight,
            'address' => $address,
            'notes'   => $notes,
            'status'           => 'selesai',
            'pickup_date'      => now()->toDateString(),
            'is_recurring'     => false,
            'skipped_dates'    => [],
        ]);

        if ($user) {
            $user->increment('points', $totalPoints);
            $user->increment('total_points', $totalPoints);
        }

        return back()->with('success', 'Setoran drop-off berhasil dicatat (' . $totalWeight . ' kg)!');
    }

    // 8. Kurir: Reschedule jadwal penjemputan & kirim notifikasi email ke customer
    public function reschedule(Request $request, Pickup $pickup)
    {
        $request->validate([
            'new_pickup_date' => 'required|date|after_or_equal:today',
            'reason'          => 'required|string|max:500',
        ]);

        // Update tanggal penjemputan & catat alasan reschedule di notes
        $catatanBaru = trim(($pickup->notes ? $pickup->notes . ' | ' : '') . '[RESCHEDULE: ' . $request->reason . ']');

        $pickup->update([
            'pickup_date' => $request->new_pickup_date,
            'notes'       => $catatanBaru,
        ]);

        // Kirim email notifikasi ke customer jika emailnya tersedia
        if ($pickup->user && $pickup->user->email) {
            $formattedDate = Carbon::parse($request->new_pickup_date)->translatedFormat('l, d F Y');

            Mail::to($pickup->user->email)->send(
                new PickupRescheduledMail($pickup, $formattedDate, $request->reason)
            );
        }

        return back()->with('success', 'Jadwal berhasil di-reschedule dan notifikasi email telah dikirim ke customer!');
    }
}