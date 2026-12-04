<?php

namespace App\Http\Controllers;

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
        $vouchers = Voucher::all();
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
}