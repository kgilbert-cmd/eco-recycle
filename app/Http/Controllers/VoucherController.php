<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class VoucherController extends Controller
{
    // 1. Menampilkan katalog voucher & voucher milik Warga (dengan filter kafe, urutan kedaluwarsa, & history)
    public function index(Request $request)
    {
        // Ambil semua akun mitra kafe untuk isi dropdown filter
        $cafes = User::where('role', 'mitra_kafe')->orderBy('name')->get();

        // Query katalog voucher (sembunyikan 0 pts hasil QR BYOT & voucher kadaluwarsa)
        $query = Voucher::with('cafe')
            ->where('points_required', '>', 0)
            ->where(function ($q) {
                $q->whereNull('valid_until')
                  ->orWhere('valid_until', '>=', now()->toDateString());
            });

        // Jika warga memilih filter kafe tertentu di katalog
        if ($request->filled('cafe_id')) {
            $query->where('cafe_id', $request->cafe_id);
        }

        $vouchers = $query->latest()->get();

        // Ambil semua voucher milik warga
        $allUserVouchers = VoucherRedemption::with('voucher.cafe')
            ->where('user_id', Auth::id())
            ->get();

        // Pisahkan voucher yang sudah digunakan untuk modal History
        $usedVouchers = $allUserVouchers
            ->where('status', 'digunakan')
            ->sortByDesc(fn ($item) => $item->used_at ?? $item->updated_at)
            ->values();

        // Filter voucher untuk tampilan utama "Voucher Saya" (hanya aktif & kedaluwarsa <= 7 hari)
        $today = now()->startOfDay();
        $sevenDaysAgo = now()->subDays(7)->startOfDay();

        $myVouchers = $allUserVouchers
            ->where('status', 'aktif')
            ->filter(function ($item) use ($sevenDaysAgo) {
                $validUntil = $item->voucher->valid_until;
                // Jika tidak punya tanggal berlaku, tetap tampilkan
                if (!$validUntil) {
                    return true;
                }
                // Hilang otomatis jika sudah lebih dari 7 hari sejak tanggal kedaluwarsa
                return $validUntil->copy()->startOfDay()->gte($sevenDaysAgo);
            });

        // Filter dropdown kafe khusus bagian "Voucher Saya"
        if ($request->filled('my_cafe_id')) {
            $myVouchers = $myVouchers->filter(function ($item) use ($request) {
                return (string) $item->voucher->cafe_id === (string) $request->my_cafe_id;
            });
        }

        // Urutan dropdown kedaluwarsa: 'terdekat' (default) atau 'terjauh'
        $sortExpiry = $request->input('my_sort', 'terdekat');

        $myVouchers = $myVouchers->sort(function ($a, $b) use ($today, $sortExpiry) {
            $aDate = $a->voucher->valid_until?->copy()->startOfDay();
            $bDate = $b->voucher->valid_until?->copy()->startOfDay();

            $aExpired = $aDate && $aDate->lt($today);
            $bExpired = $bDate && $bDate->lt($today);

            // 1. Yang AKTIF selalu di atas, yang KEDALUWARSA di bawah
            if ($aExpired !== $bExpired) {
                return $aExpired ? 1 : -1;
            }

            // 2. Urutkan berdasarkan tanggal kedaluwarsa (terdekat vs terjauh)
            // Voucher tanpa tanggal berlaku (null) ditaruh paling akhir di kelompoknya
            if ($aDate && !$bDate) return -1;
            if (!$aDate && $bDate) return 1;
            if (!$aDate && !$bDate) return $b->created_at <=> $a->created_at;

            return $sortExpiry === 'terjauh'
                ? $bDate <=> $aDate
                : $aDate <=> $bDate;
        })->values();

        $redeemedVoucherIds = $allUserVouchers->pluck('voucher_id')->unique()->values()->all();

        return view('vouchers.index', compact('vouchers', 'myVouchers', 'usedVouchers', 'cafes', 'sortExpiry', 'redeemedVoucherIds'));
    }

    // 2. Warga menukar poin dengan kode voucher
    public function redeem(Voucher $voucher)
    {
        $user = Auth::user();

        // Cek apakah warga sudah pernah menukar voucher ini
        $alreadyRedeemed = VoucherRedemption::where('user_id', $user->id)
            ->where('voucher_id', $voucher->id)
            ->exists();

        if ($alreadyRedeemed) {
            return redirect()->back()->with('error', 'Voucher ini sudah pernah Anda tukar (batas 1x tukar per voucher).');
        }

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

        $code = strtoupper(trim($request->redemption_code));

        $redemption = VoucherRedemption::with('voucher')
            ->where('redemption_code', $code)
            ->where('status', 'aktif')
            ->first();

        if (!$redemption) {
            return redirect()->back()->with('error', 'Kode voucher tidak valid atau sudah digunakan!');
        }

        // Cek kepemilikan kafe: hanya kafe pembuat voucher yang boleh redeem
        if (!$redemption->voucher || (int) $redemption->voucher->cafe_id !== (int) Auth::id()) {
            return redirect()->back()->with('error', 'Voucher ini bukan milik kafe Anda dan tidak dapat diklaim di sini.');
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
                'cafe_id'         => $cafe->id,
                'points_required' => 0,
                'discount_amount' => 0,
                'promo_label'     => $promoTitle,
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

    // 5. Mitra Kafe menambahkan voucher baru
    public function storeByCafe(Request $request)
    {
        $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string|max:500',
            'points_required' => 'required|integer|min:1',
            'promo_label'     => 'required|string|max:100',
            'valid_until'     => 'required|date|after_or_equal:today',
        ]);

        Voucher::create([
            'cafe_id'         => Auth::id(),
            'title'           => $request->title,
            'description'     => $request->description,
            'points_required' => $request->points_required,
            'discount_amount' => 0,
            'promo_label'     => $request->promo_label,
            'valid_until'     => $request->valid_until,
        ]);

        return back()->with('success', 'Voucher berhasil ditambahkan dan dipublikasikan!');
    }

    // 6. Mitra Kafe mengedit voucher miliknya
    public function updateByCafe(Request $request, Voucher $voucher)
    {
        abort_if($voucher->cafe_id !== Auth::id(), 403);

        $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string|max:500',
            'points_required' => 'required|integer|min:1',
            'promo_label'     => 'required|string|max:100',
            'valid_until'     => 'required|date',
        ]);

        $voucher->update($request->only([
            'title', 'description', 'points_required', 'promo_label', 'valid_until'
        ]));

        return back()->with('success', 'Voucher berhasil diperbarui!');
    }

    // 7. Mitra Kafe menghapus voucher miliknya
    public function destroyByCafe(Voucher $voucher)
    {
        abort_if($voucher->cafe_id !== Auth::id(), 403);
        $voucher->delete();

        return back()->with('success', 'Voucher berhasil dihapus!');
    }
}