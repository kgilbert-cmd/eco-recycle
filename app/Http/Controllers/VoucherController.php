<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VoucherController extends Controller
{
    // 1. Menampilkan katalog voucher & voucher milik Warga
    public function index()
    {
        $vouchers = Voucher::where('points_required', '>', 0)->get();
        $myVouchers = VoucherRedemption::with('voucher')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('vouchers.index', compact('vouchers', 'myVouchers'));
    }

    // 2. Warga menukar poin dengan kode voucher
    public function redeem(Voucher $voucher)
    {
        $user = Auth::user();

        if ($user->points < $voucher->points_required) {
            return redirect()->back()->with('error', 'Poin Anda tidak cukup!');
        }

        // Potong Poin Warga
        $user->decrement('points', $voucher->points_required);

        // Buat Kode Unik Voucher (Contoh: ECO-A1B2C3)
        $code = 'ECO-' . strtoupper(Str::random(6));

        VoucherRedemption::create([
            'user_id' => $user->id,
            'voucher_id' => $voucher->id,
            'redemption_code' => $code,
            'status' => 'aktif',
        ]);

        return redirect()->back()->with('success', 'Berhasil menukar voucher! Kode: ' . $code);
    }

    // 3. Mitra Kafe memverifikasi / klaim kode voucher Warga
    public function useVoucher(Request $request)
    {
        $request->validate([
            'redemption_code' => 'required|string',
        ]);

        $redemption = VoucherRedemption::where('redemption_code', strtoupper($request->redemption_code))
            ->where('status', 'aktif')
            ->first();

        if (!$redemption) {
            return redirect()->back()->with('error', 'Kode voucher tidak valid atau sudah digunakan!');
        }

        $redemption->update([
            'status' => 'digunakan',
            'used_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Voucher berhasil diklaim untuk transaksi Eco-Cup!');
    }

    // 4. Warga klaim voucher otomatis dari scan QR dinamis kafe
    public function claimFromQr(Request $request, User $cafe)
    {
        $token = $request->query('token');
        $exp   = (int) $request->query('exp');

        // Validasi parameter QR
        if (!$token || !$exp) {
            return redirect()->route('vouchers.index')
                ->with('error', 'QR Code tidak valid. Pastikan Anda memindai QR resmi dari kasir kafe.');
        }

        // 1. Cek apakah QR sudah lewat 60 detik
        if (time() > $exp) {
            return redirect()->route('vouchers.index')
                ->with('error', 'QR Code sudah kedaluwarsa (lebih dari 60 detik). Minta kasir menampilkan QR baru!');
        }

        // 2. Cek apakah token QR sudah pernah dipakai (1 QR = 1 kali scan)
        $cacheKey = 'used_tumbler_qr_' . $cafe->id . '_' . $token;
        if (Cache::has($cacheKey)) {
            return redirect()->route('vouchers.index')
                ->with('error', 'QR Code ini sudah pernah digunakan oleh pelanggan lain!');
        }

        // Tandai token sebagai sudah terpakai (simpan di cache selama 5 menit)
        Cache::put($cacheKey, true, now()->addMinutes(5));

        // Ambil judul promo aktif milik kafe
        $promoTitle = $cafe->tumbler_promo_title ?: 'Promo Bawa Tumbler';

        // Cari atau buat record voucher khusus promo kafe ini
        $voucher = Voucher::firstOrCreate(
            [
                'title' => $promoTitle . ' — ' . $cafe->name,
            ],
            [
                'points_required' => 0,
                'discount_amount' => 0,
                'tier'            => 'bronze',
                'description'     => 'Voucher otomatis dari aksi Bawa Tumbler (BYOT) di ' . $cafe->name,
            ]
        );

        // Buat kode unik & masukkan ke "Voucher Saya" milik warga
        $code = 'BYOT-' . strtoupper(Str::random(6));

        VoucherRedemption::create([
            'user_id'         => Auth::id(),
            'voucher_id'      => $voucher->id,
            'redemption_code' => $code,
            'status'          => 'aktif',
        ]);

        return redirect()->route('vouchers.index')
            ->with('success', "Berhasil! Voucher \"{$promoTitle}\" dari {$cafe->name} masuk ke Voucher Saya (Kode: {$code}).");
    }
}