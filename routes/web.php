<?php

use App\Http\Controllers\PickupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Utama (Auto-Redirect Berdasarkan Role)
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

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

        // Katalog & Penukaran Voucher
        Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
        Route::post('/vouchers/{voucher}/redeem', [VoucherController::class, 'redeem'])->name('vouchers.redeem');
    });

    // --- FITUR MITRA KURIR ---
    Route::middleware('role:mitra_kurir')->group(function () {
        Route::get('/mitra-kurir/dashboard', function () {
            return view('dashboard-kurir');
        })->name('kurir.dashboard');

        Route::get('/mitra-kurir/pickups', [PickupController::class, 'kurirIndex'])->name('kurir.pickups.index');
        Route::patch('/mitra-kurir/pickups/{pickup}', [PickupController::class, 'updateStatus'])->name('kurir.pickups.update');
    });

    // --- FITUR MITRA KAFE ---
    Route::middleware('role:mitra_kafe')->group(function () {
        Route::get('/mitra-kafe/dashboard', function () {
            return view('dashboard-kafe');
        })->name('kafe.dashboard');

        Route::post('/mitra-kafe/vouchers/use', [VoucherController::class, 'useVoucher'])->name('kafe.vouchers.use');
    });

    // Route Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';