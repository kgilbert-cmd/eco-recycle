<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $pickupDate = $request->pickup_date ?? now()->toDateString();
        $session = $request->session ?? 'Sesi Pagi'; // sesuaikan dengan nama input sesi di form kamu

        // Hitung total berat yang sudah diajukan customer pada tanggal & sesi yang sama (selain yang dibatalkan/ditolak)
        $existingWeight = \App\Models\Pickup::where('user_id', $userId)
            ->whereDate('pickup_date', $pickupDate)
            ->where('notes', 'like', "%{$session}%")
            ->whereNotIn('status', ['dibatalkan', 'cancelled', 'ditolak', 'rejected'])
            ->sum('estimated_weight');

        $newWeight = (float) $request->estimated_weight;

        if (($existingWeight + $newWeight) > 20) {
            $sisa = max(0, 20 - $existingWeight);
            return back()
                ->withInput()
                ->withErrors([
                    'estimated_weight' => "Kuota penjemputan {$session} pada {$pickupDate} sudah penuh / melebihi batas 20 kg. Sisa kuota Anda: {$sisa} kg."
                ]);
        }
        
        Pickup::create([
            'user_id'          => Auth::id(),
            'waste_type'       => $request->waste_type,
            'estimated_weight' => $request->estimated_weight,
            'address'          => $request->address,
            'notes'            => $request->notes,
            'status'           => 'pending',
            'pickup_date'      => $request->pickup_date,
            'is_recurring'     => $isRecurring,
            'recurring_days'   => $recurringDays,
            'skipped_dates'    => [],
        ]);

        return redirect()->route('pickups.index')->with('success', 'Pengajuan setor sampah berhasil dikirim!');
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

        // Cek apakah admin memilih user terdaftar dari format "Nama (email@domain.com)"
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

        Pickup::create([
            'user_id'          => $user ? $user->id : auth()->id(),
            'waste_type'       => $wasteLabel,
            'estimated_weight' => $totalWeight,
            'address'          => '[DROP-OFF ' . strtoupper($request->hub_location) . '] Eco-Hub ' . $request->hub_location,
            'notes'            => $notes,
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
}