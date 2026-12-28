<?php

use App\Http\Controllers\PickupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoucherController;
use App\Mail\CafePartnershipApprovedMail;
use App\Models\CafePartnership;
use App\Models\Pickup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use App\Mail\CafePartnershipRejectedMail;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Utama (Auto-Redirect Berdasarkan Role)
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'mitra_kurir') {
            return redirect()->route('kurir.dashboard');
        }

        if ($role === 'mitra_kafe') {
            return redirect()->route('kafe.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');

    // --- FITUR WARGA (SETOR SAMPAH & VOUCHER) ---
    Route::middleware('role:pribadi')->group(function () {
        // Pickup Sampah
        Route::get('/pickups', [PickupController::class, 'index'])->name('pickups.index');
        Route::get('/pickups/create', [PickupController::class, 'create'])->name('pickups.create');
        Route::post('/pickups', [PickupController::class, 'store'])->name('pickups.store');

        // Customer menyetujui jadwal dari kurir
        Route::post('/pickups/{pickup}/reschedule/accept', function (Pickup $pickup) {
            abort_if($pickup->user_id !== auth()->id(), 403);

            if ($pickup->reschedule_expires_at && now()->greaterThan($pickup->reschedule_expires_at)) {
                $pickup->update(['status' => 'dibatalkan']);
                return back()->with('error', 'Waktu konfirmasi 24 jam telah habis. Penjemputan otomatis dibatalkan, silakan buat form pengambilan baru.');
            }

            $pickup->update([
                'status'                => 'dijadwalkan_ulang',
                'reschedule_expires_at' => null,
            ]);

            return back()->with('success', 'Jadwal baru disetujui! Kurir akan menjemput pada waktu tersebut.');
        })->name('pickups.reschedule.accept');

        // Katalog & Penukaran Voucher
        Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
        Route::post('/vouchers/{voucher}/redeem', [VoucherController::class, 'redeem'])->name('vouchers.redeem');

        // Klaim Voucher Otomatis dari Scan QR Dinamis Kafe
        Route::get('/tumbler/claim/{cafe}', [VoucherController::class, 'claimFromQr'])->name('tumbler.claim');

        // Customer mengajukan jadwal alternatif (Tanggal + Sesi Pagi / Sesi Sore)
        Route::post('/pickups/{pickup}/reschedule/counter', function (Request $request, Pickup $pickup) {
            abort_if($pickup->user_id !== auth()->id(), 403);

            $request->validate([
                'proposed_date'    => 'required|date|after_or_equal:today',
                'proposed_session' => 'required|in:Sesi Pagi,Sesi Sore',
            ]);

            $jam = $request->proposed_session === 'Sesi Pagi' ? '08:00:00' : '15:00:00';
            $proposedDateTime = $request->proposed_date . ' ' . $jam;

            $pickup->update([
                'status'                  => 'menunggu_konfirmasi_reschedule',
                'proposed_pickup_time'    => $proposedDateTime,
                'reschedule_reason'       => 'Usulan jadwal alternatif dari customer (' . $request->proposed_session . ')',
                'reschedule_requested_at' => now(),
                'reschedule_expires_at'   => now()->addHours(24),
                'reschedule_by'           => 'customer',
            ]);

            return back()->with('success', "Usulan jadwal baru ({$request->proposed_date} - {$request->proposed_session}) berhasil dikirim ke kurir.");
        })->name('pickups.reschedule.counter');

        // Customer meliburkan tanggal tertentu untuk jadwal rutin (tidak ada sampah)
        Route::post('/pickups/{pickup}/skip-date', function (Request $request, Pickup $pickup) {
            abort_if($pickup->user_id !== auth()->id(), 403);

            $request->validate([
                'skip_date' => 'required|date|after_or_equal:today',
            ]);

            $skipped = $pickup->skipped_dates ?? [];
            if (!in_array($request->skip_date, $skipped)) {
                $skipped[] = $request->skip_date;
                sort($skipped);
            }

            $pickup->update(['skipped_dates' => $skipped]);

            return back()->with('success', "Penjemputan tanggal {$request->skip_date} berhasil diliburkan.");
        })->name('pickups.skip-date');
    });

    // --- FITUR MITRA KURIR ---
    Route::middleware('role:mitra_kurir')->group(function () {
        Route::get('/mitra-kurir/dashboard', function () {
            $email = strtolower(auth()->user()->email);

            // Deteksi zona otomatis dari email kurir yang login
            $myZone = 'Pusat';
            if (str_contains($email, 'barat'))        $myZone = 'Barat';
            elseif (str_contains($email, 'timur'))    $myZone = 'Timur';
            elseif (str_contains($email, 'selatan'))  $myZone = 'Selatan';
            elseif (str_contains($email, 'utara'))    $myZone = 'Utara';

            $selectedDate = request('tanggal', now()->toDateString());
            $myPickups = Pickup::with('user')
                ->where('address', 'like', "%{$myZone}%")
                ->whereDate('pickup_date', $selectedDate)
                ->orderByDesc('created_at')
                ->get();

            return view('dashboard-kurir', compact('myZone', 'myPickups'));
        })->name('kurir.dashboard');

        Route::get('/mitra-kurir/pickups', [PickupController::class, 'kurirIndex'])->name('kurir.pickups.index');
        Route::patch('/mitra-kurir/pickups/{pickup}', [PickupController::class, 'updateStatus'])->name('kurir.pickups.update');

        Route::patch('/mitra-kurir/pickups/{pickup}/complete', function (Request $request, Pickup $pickup) {
        if (!in_array($pickup->status, ['selesai', 'completed'])) {
            // Cek apakah jadwal penjemputan sudah lewat dari hari ini
            $jadwalTanggal = $pickup->pickup_date
                ? \Carbon\Carbon::parse($pickup->pickup_date)->startOfDay()
                : $pickup->created_at->startOfDay();

            $isLate = now()->startOfDay()->greaterThan($jadwalTanggal);

            // Jika telat (diselesaikan di keesokan hari atau lebih), wajib isi alasan
            if ($isLate) {
                $request->validate([
                    'late_completion_reason' => 'required|string|min:5|max:255',
                ], [
                    'late_completion_reason.required' => 'Karena penjemputan melewati jadwal, wajib mengisi alasan keterlambatan klik selesai.',
                ]);
            }

            $actualWeight = (float) ($request->input('actual_weight') ?: $pickup->estimated_weight);

            $earnedPoints = 0;
            $notes = $pickup->notes ?? '';

            // Hitung satu per satu dari [Rincian: Plastik: 2 kg | Kertas: 5 kg | Kaca: 5 kg | Logam: 5 kg]
            if (preg_match('/\[Rincian:\s*([^\]]+)\]/i', $notes, $rincianMatch)) {
                $items = explode('|', $rincianMatch[1]);
                foreach ($items as $item) {
                    if (preg_match('/(plastik|kertas|kardus|kaca|botol|logam|kaleng)\s*:\s*([\d.,]+)/i', trim($item), $m)) {
                        $jenis = strtolower($m[1]);
                        $berat = (float) str_replace(',', '.', $m[2]);

                        $tarif = match (true) {
                            str_contains($jenis, 'logam'), str_contains($jenis, 'kaleng') => 800,
                            str_contains($jenis, 'plastik') => 500,
                            str_contains($jenis, 'kaca'), str_contains($jenis, 'botol') => 400,
                            str_contains($jenis, 'kertas'), str_contains($jenis, 'kardus') => 300,
                            default => 400,
                        };

                        $earnedPoints += (int) round($berat * $tarif);
                    }
                }
            }

            // Fallback jika pesanan lama tidak punya [Rincian: ...] (hanya 1 jenis sampah)
            if ($earnedPoints === 0) {
                $type = strtolower($pickup->waste_type ?? '');
                $rate = match (true) {
                    str_contains($type, 'logam'), str_contains($type, 'kaleng') => 800,
                    str_contains($type, 'plastik') => 500,
                    str_contains($type, 'kaca'), str_contains($type, 'botol') => 400,
                    str_contains($type, 'kertas'), str_contains($type, 'kardus') => 300,
                    default => 400,
                };
                $earnedPoints = (int) round($actualWeight * $rate);
            }

            $pickup->update([
                'status'                 => 'selesai',
                'estimated_weight'       => $actualWeight,
                'completed_at'           => now(),
                'is_late_completion'     => $isLate,
                'late_completion_reason' => $isLate ? $request->late_completion_reason : null,
            ]);

            if ($pickup->user) {
                $pickup->user->increment('points', $earnedPoints);
                $pickup->user->increment('total_points', $earnedPoints);
            }
        }

        return back()->with('success', 'Rute #1 selesai dijemput! Posisi kurir berpindah ke lokasi ini & rute berikutnya naik menjadi Rute #1.');
    })->name('kurir.pickups.complete');

        // Route Kurir Mengajukan Reschedule (Tanggal + Sesi Pagi / Sesi Sore)
        Route::post('/mitra-kurir/pickups/{pickup}/reschedule', function (Request $request, Pickup $pickup) {
            $request->validate([
                'proposed_date'     => 'required|date|after_or_equal:today',
                'proposed_session'  => 'required|in:Sesi Pagi,Sesi Sore',
                'reschedule_reason' => 'required|string|max:255',
            ]);

            $jam = $request->proposed_session === 'Sesi Pagi' ? '08:00:00' : '15:00:00';
            $proposedDateTime = $request->proposed_date . ' ' . $jam;

            $pickup->update([
                'status'                  => 'menunggu_konfirmasi_reschedule',
                'proposed_pickup_time'    => $proposedDateTime,
                'reschedule_reason'       => $request->reschedule_reason . ' (' . $request->proposed_session . ')',
                'reschedule_requested_at' => now(),
                'reschedule_expires_at'   => now()->addHours(24),
                'reschedule_by'           => 'kurir',
            ]);

            return back()->with('success', "Permintaan pemindahan jadwal ke {$request->proposed_date} ({$request->proposed_session}) berhasil dikirim ke customer.");
        })->name('kurir.pickups.reschedule');

        Route::patch('/mitra-kurir/pickups/{pickup}/reschedule', [PickupController::class, 'reschedule'])->name('kurir.pickups.reschedule');
    });

    // --- FITUR MITRA KAFE ---
    Route::middleware('role:mitra_kafe')->group(function () {
        Route::get('/mitra-kafe/dashboard', function () {
            return view('dashboard-kafe');
        })->name('kafe.dashboard');

        Route::post('/mitra-kafe/vouchers/use', [VoucherController::class, 'useVoucher'])->name('kafe.vouchers.use');

        // Simpan Promo QR Bawa Tumbler
        Route::post('/mitra-kafe/set-tumbler-promo', function (Request $request) {
            $request->validate([
                'tumbler_promo_title' => 'required|string|max:100',
            ]);

            $user = auth()->user();
            $user->tumbler_promo_title = $request->tumbler_promo_title;
            $user->save();

            return back()->with('success', 'Promo QR Bawa Tumbler berhasil diperbarui!');
        })->name('kafe.tumbler.promo.update');

        Route::post('/mitra-kafe/vouchers', [VoucherController::class, 'storeByCafe'])->name('cafe.vouchers.store');
        Route::put('/mitra-kafe/vouchers/{voucher}', [VoucherController::class, 'updateByCafe'])->name('cafe.vouchers.update');
        Route::delete('/mitra-kafe/vouchers/{voucher}', [VoucherController::class, 'destroyByCafe'])->name('cafe.vouchers.destroy');
    });

    // Route Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- PENGAJUAN KERJA SAMA KAFE (PUBLIK / TANPA LOGIN) ---
Route::get('/gabung-kafe', function () {
    return view('cafe-join');
})->name('cafe-join.create');

Route::post('/gabung-kafe', function (Request $request) {
    $validated = $request->validate([
        'cafe_name'      => 'required|string|max:120',
        'pic_name'       => 'required|string|max:120',
        'email' => [
            'required',
            'email',
            Rule::unique('cafe_partnerships', 'email')->where(function ($query) {
                return $query->whereNotIn('status', ['rejected', 'ditolak']);
            }),
        ],
        'password'       => 'required|string|min:8|confirmed',
        'whatsapp'       => 'required|string|max:25',
        'zone'           => 'required|in:Surabaya',
        'address'        => 'required|string|max:500',
        'promo_proposal' => 'nullable|string|max:255',
    ]);

    $validated['password'] = Hash::make($validated['password']);

    
    CafePartnership::updateOrCreate(
        ['email' => $validated['email']],
        array_merge($validated, ['status' => 'pending'])
    );

    return redirect()->route('cafe-join.create')
        ->with('success', 'Pengajuan kerja sama berhasil dikirim! Setelah disetujui Admin, Anda dapat langsung login menggunakan email dan password yang Anda daftarkan.');
})->name('cafe-join.store');


// --- FITUR ADMIN ECO-RECYCLE ---
Route::middleware('role:admin')->group(function () {
    Route::post('/admin/pickups/dropoff', [\App\Http\Controllers\PickupController::class, 'adminStoreDropoff'])->name('admin.pickups.dropoff.store');

    Route::get('/admin/dashboard', function () {
        $partnerships = CafePartnership::latest()->get();

        $lateLogs = Pickup::with('user')
            ->where('is_late_completion', true)
            ->latest('completed_at')
            ->get();

        $allPickups = Pickup::with('user')->latest()->get();
        
       // Ambil titik lokasi terakhir penjemputan khusus 5 armada kurir Surabaya
        $couriers = User::where('role', 'mitra_kurir')
            ->where('email', 'like', 'kurir.%@ecorecycle.id')
            ->get();
        $courierLocations = $couriers->map(function ($courier) {
            $zone = 'Pusat';
            if (str_contains(strtolower($courier->email), 'barat')) $zone = 'Barat';
            elseif (str_contains(strtolower($courier->email), 'timur')) $zone = 'Timur';
            elseif (str_contains(strtolower($courier->email), 'selatan')) $zone = 'Selatan';
            elseif (str_contains(strtolower($courier->email), 'utara')) $zone = 'Utara';

            $lastPickup = Pickup::where('address', 'like', "%Surabaya {$zone}%")
                ->orderByRaw("CASE WHEN status IN ('selesai', 'completed') THEN 0 ELSE 1 END")
                ->orderByDesc('updated_at')
                ->first();

            $lat = null;
            $lng = null;
            if ($lastPickup && $lastPickup->notes && preg_match('/GPS:\s*([-\d.]+)\s*,\s*([-\d.]+)/', $lastPickup->notes, $matches)) {
                $lat = (float) $matches[1];
                $lng = (float) $matches[2];
            }

            return [
                'name'       => $courier->name,
                'zone'       => "Surabaya {$zone}",
                'address'    => $lastPickup?->address ?? 'Belum ada penjemputan',
                'status'     => $lastPickup?->status ?? '-',
                'updated_at' => $lastPickup?->updated_at?->diffForHumans() ?? '-',
                'lat'        => $lat,
                'lng'        => $lng,
            ];
        });

        return view('dashboard-admin', compact('partnerships', 'courierLocations', 'allPickups', 'lateLogs'));
    })->name('admin.dashboard');

    // Setujui Pengajuan Kafe & Otomatis Buat Akun Login mitra_kafe
    Route::post('/admin/partnerships/{partnership}/approve', function (CafePartnership $partnership) {
        if ($partnership->status === 'approved') {
            return back()->with('success', 'Pengajuan ini sudah disetujui sebelumnya.');
        }

        $existingUser = User::where('email', $partnership->email)->first();

        if (!$existingUser) {
            User::create([
                'name'     => $partnership->cafe_name,
                'email'    => $partnership->email,
                'password' => $partnership->password ?? Hash::make('password123'),
                'role'     => 'mitra_kafe',
            ]);
            $msg = "Pengajuan {$partnership->cafe_name} disetujui! Akun mitra_kafe ({$partnership->email}) aktif dan siap login dengan password yang didaftarkan kafe.";
        } else {
            $existingUser->update([
                'role' => 'mitra_kafe',
            ]);
            $msg = "Pengajuan {$partnership->cafe_name} disetujui! Akun {$partnership->email} diperbarui menjadi role mitra_kafe.";
        }

        $partnership->update(['status' => 'approved']);
        Mail::to($partnership->email)->send(new CafePartnershipApprovedMail($partnership));

        return back()->with('success', $msg);
    })->name('admin.partnerships.approve');

    // Tolak Pengajuan Kafe
    Route::post('/admin/partnerships/{partnership}/reject', function (CafePartnership $partnership) {
        $partnership->update(['status' => 'rejected']);

        // Kirim email notifikasi penolakan otomatis ke email kafe
        Mail::to($partnership->email)->send(new CafePartnershipRejectedMail($partnership));

        \App\Models\User::where('email', $partnership->email)
            ->where('role', 'mitra_kafe')
            ->delete();

        return back()->with('success', "Pengajuan {$partnership->cafe_name} telah ditolak.");
    })->name('admin.partnerships.reject');

    Route::get('/admin/customers', function () {
        $customers = User::where('role', 'pribadi')
            ->latest()
            ->get();

        return view('admin.customers', compact('customers'));
    })->name('admin.customers');

    // Halaman Permintaan Sampah (Admin)
    Route::get('/admin/pickups', function () {
        $allPickups = Pickup::with('user')->latest()->get();
        return view('admin.pickups', compact('allPickups'));
    })->name('admin.pickups');

    // Halaman Mitra Kafe (Admin)
    Route::get('/admin/partnerships', function () {
        $partnerships = CafePartnership::latest()->get();
        return view('admin.partnerships', compact('partnerships'));
    })->name('admin.partnerships');

    // Route Admin mengubah status Pickup maupun Drop-off (Override)
    Route::patch('/admin/pickups/{pickup}/status', function (\Illuminate\Http\Request $request, \App\Models\Pickup $pickup) {
        $request->validate([
            'status' => 'required|in:pending,dijemput,diproses,selesai,dibatalkan',
            'actual_weight' => 'nullable|numeric|min:0',
        ]);

        $previousStatus = strtolower($pickup->status);
        $newStatus = $request->status;

        $updateData = [
            'status' => $newStatus,
        ];

        if ($request->filled('actual_weight')) {
            $updateData['estimated_weight'] = $request->actual_weight;
        }

        // Jika diubah jadi selesai oleh admin
        if ($newStatus === 'selesai' && $previousStatus !== 'selesai') {
            $updateData['completed_at'] = now();

            // Hitung & tambahkan poin ke warga (sama seperti logika kurir)
            $weight = $request->filled('actual_weight') ? (float) $request->actual_weight : (float) $pickup->estimated_weight;
            $type = strtolower($pickup->waste_type ?? '');
            $rate = str_contains($type, 'kertas') ? 300 : 500; // sesuaikan tarif poin kamu
            $earnedPoints = (int) round($weight * $rate);

            if ($pickup->user) {
                $pickup->user->increment('points', $earnedPoints);
            }
        }

        $pickup->update($updateData);

        return back()->with('success', 'Status permintaan berhasil diperbarui oleh Admin!');
    })->name('admin.pickups.update-status');

    // --- MANAJEMEN KURIR (ADMIN) ---
    Route::get('/admin/kurir', function () {
        $couriers = User::where('role', 'mitra_kurir')->latest()->get();
        return view('admin.kurir', compact('couriers'));
    })->name('admin.kurir');

    Route::post('/admin/kurir', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'mitra_kurir',
        ]);

        return back()->with('success', 'Kurir baru berhasil ditambahkan!');
    })->name('admin.kurir.store');

    Route::put('/admin/kurir/{id}', function (\Illuminate\Http\Request $request, $id) {
        $courier = User::where('role', 'mitra_kurir')->findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $courier->id,
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $courier->update($data);

        return back()->with('success', 'Profil kurir berhasil diperbarui!');
    })->name('admin.kurir.update');

    Route::delete('/admin/kurir/{id}', function ($id) {
        $courier = User::where('role', 'mitra_kurir')->findOrFail($id);
        $courier->delete();

        return back()->with('success', 'Kurir berhasil dihapus!');
    })->name('admin.kurir.destroy');

    // Halaman Edit Kemitraan Kafe
    Route::get('/admin/partnerships/{partnership}/edit', function (CafePartnership $partnership) {
        return view('admin.partnerships-edit', compact('partnership'));
    })->middleware('auth')->name('admin.partnerships.edit');

    // Simpan Perubahan Data Kemitraan Kafe (sekaligus sinkron nama & email ke tabel users)
    Route::put('/admin/partnerships/{partnership}', function (Request $request, CafePartnership $partnership) {
        $validated = $request->validate([
            'cafe_name'      => 'required|string|max:120',
            'pic_name'       => 'required|string|max:120',
            'email'          => 'required|email|max:150|unique:cafe_partnerships,email,' . $partnership->id,
            'whatsapp'       => 'required|string|max:25',
            'zone'           => 'required|in:Surabaya',
            'address'        => 'required|string|max:500',
            'promo_proposal' => 'nullable|string|max:255',
            'status'         => 'required|in:pending,approved,rejected',
        ]);

        $oldEmail = $partnership->email;
        $partnership->update($validated);

        User::where('email', $oldEmail)->where('role', 'mitra_kafe')->update([
            'name'  => $validated['cafe_name'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Data kafe {$partnership->cafe_name} berhasil diperbarui!");
    })->name('admin.partnerships.update');

    // Hapus Kemitraan Kafe + Akun Login mitra_kafe terkait
    Route::delete('/admin/partnerships/{partnership}', function (CafePartnership $partnership) {
        $cafeName = $partnership->cafe_name;

        User::where('email', $partnership->email)->where('role', 'mitra_kafe')->delete();
        $partnership->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', "Kafe {$cafeName} beserta akun loginnya berhasil dihapus.");
    })->name('admin.partnerships.destroy');

});

require __DIR__.'/auth.php';