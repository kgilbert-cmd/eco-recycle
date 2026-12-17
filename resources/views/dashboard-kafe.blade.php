<x-app-layout>
    @php
        // Ambil data riwayat penukaran voucher customer (menyesuaikan struktur tabel user_vouchers / UserVoucher)
        $hasUserVoucherModel = class_exists(\App\Models\UserVoucher::class);

        $allRedemptions = collect();
        if ($hasUserVoucherModel) {
            $allRedemptions = \App\Models\UserVoucher::with(['user', 'voucher'])
                ->orderByDesc('updated_at')
                ->get();
        } elseif (\Illuminate\Support\Facades\Schema::hasTable('user_vouchers')) {
            $allRedemptions = \Illuminate\Support\Facades\DB::table('user_vouchers')
                ->leftJoin('users', 'user_vouchers.user_id', '=', 'users.id')
                ->leftJoin('vouchers', 'user_vouchers.voucher_id', '=', 'vouchers.id')
                ->select(
                    'user_vouchers.*',
                    'users.name as user_name',
                    'users.email as user_email',
                    'vouchers.title as voucher_title',
                    'vouchers.points_required as voucher_points',
                    'vouchers.discount_amount as voucher_discount'
                )
                ->orderByDesc('user_vouchers.updated_at')
                ->get();
        }

        // Pisahkan voucher yang masih aktif (belum dipakai) & yang sudah diklaim di kafe
        $usedVouchers = $allRedemptions->filter(function ($item) {
            $status = strtolower($item->status ?? '');
            return in_array($status, ['used', 'terpakai', 'claimed', 'selesai']) || !empty($item->used_at);
        });

        $activeVouchers = $allRedemptions->filter(function ($item) {
            $status = strtolower($item->status ?? '');
            return !in_array($status, ['used', 'terpakai', 'claimed', 'selesai']) && empty($item->used_at);
        });

        $todayClaimsCount = $usedVouchers->filter(function ($item) {
            $date = $item->used_at ?? $item->updated_at ?? null;
            return $date && \Carbon\Carbon::parse($date)->isToday();
        })->count();

        $totalCupsSaved = $usedVouchers->count(); // 1 voucher Eco-Cup = 1 cup plastik sekali pakai dicegah
    @endphp

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-eco-dark text-eco-cream text-[11px] font-bold uppercase tracking-wider">
                        ☕ Mitra Kafe Eco-Cup
                    </span>
                    <span class="text-xs text-gray-500 font-semibold">Program Bring Your Own Tumbler (BYOT)</span>
                </div>
                <h2 class="font-heading font-extrabold text-2xl text-eco-dark mt-1 leading-tight">
                    {{ auth()->user()->name ?? 'Dashboard Mitra Kafe (Eco-Cup)' }}
                </h2>
            </div>

            <div class="flex items-center gap-2.5 bg-white px-4 py-2.5 rounded-2xl border border-eco-sage/40 shadow-xs text-xs">
                <span class="text-lg">🥤</span>
                <div>
                    <p class="font-bold text-eco-dark">Dampak Zero-Waste Kafe</p>
                    <p class="text-emerald-700 font-semibold">{{ $totalCupsSaved }} Cup Plastik Sekali Pakai Dicegah</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="pt-4 pb-14 bg-eco-cream min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-900 rounded-2xl text-sm font-semibold flex items-center gap-2">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-100 border border-rose-300 text-rose-900 rounded-2xl text-sm font-semibold flex items-center gap-2">
                    <span>⚠️</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- 1. STATISTIK SINGKAT MITRA KAFE -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-eco-dark text-white p-5 rounded-3xl shadow-xs">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-eco-sage block">Klaim Eco-Cup Hari Ini</span>
                    <p class="font-heading font-extrabold text-3xl text-eco-cream mt-1">
                        {{ $todayClaimsCount }} <span class="text-xs font-normal text-eco-sage">Transaksi</span>
                    </p>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-eco-sage/35 shadow-xs">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block">Total Voucher Terverifikasi</span>
                    <p class="font-heading font-extrabold text-3xl text-eco-dark mt-1">
                        {{ $usedVouchers->count() }} <span class="text-xs font-normal text-gray-500">Voucher</span>
                    </p>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-eco-sage/35 shadow-xs">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800 block">Cup Plastik Terselamatkan</span>
                    <p class="font-heading font-extrabold text-3xl text-emerald-800 mt-1">
                        {{ $totalCupsSaved }} <span class="text-xs font-normal text-gray-500">Gelas Plastik</span>
                    </p>
                </div>
            </div>

            <!-- 2. FORM VERIFIKASI VOUCHER + SOP WAJIB BAWA TUMBLER -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- Kolom Kiri (7 Kolom): Verifikasi Kode Kasir -->
                <div class="lg:col-span-7 bg-white overflow-hidden shadow-xs rounded-3xl border border-eco-sage/35 p-6 sm:p-8 space-y-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="w-12 h-12 bg-eco-cream rounded-2xl flex items-center justify-center text-eco-dark font-bold text-2xl mb-3">
                                ☕
                            </div>
                            <h3 class="font-heading font-extrabold text-2xl text-eco-dark">
                                Verifikasi Kode Voucher Eco-Cup
                            </h3>
                            <p class="text-sm text-gray-600 mt-1 leading-relaxed">
                                Masukkan kode voucher hasil penukaran poin pelanggan untuk memberikan diskon minuman dengan <strong>tumbler pribadi</strong>.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('kafe.vouchers.use') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="redemption_code" class="block text-xs font-extrabold uppercase tracking-wider text-gray-500 mb-1.5">
                                Kode Unik Voucher Pelanggan
                            </label>
                            <input type="text" id="redemption_code" name="redemption_code"
                                   class="w-full rounded-2xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark uppercase tracking-widest font-mono text-xl p-3.5 text-eco-dark bg-eco-cream/30"
                                   placeholder="Contoh: ECO-A1B2C3" required>
                        </div>

                        <!-- SOP Wajib Cek Tumbler Fisik -->
                        <label class="flex items-start gap-3 p-4 rounded-2xl bg-amber-50/80 border border-amber-200 cursor-pointer select-none">
                            <input type="checkbox" required
                                   class="mt-0.5 rounded border-amber-400 text-eco-dark focus:ring-eco-dark">
                            <span class="text-xs text-amber-950 leading-relaxed">
                                <strong>Konfirmasi Kasir (Syarat Eco-Cup):</strong> Pelanggan benar-benar membawa <strong>tumbler / botol minum pribadi</strong> untuk diisi minuman (tidak menggunakan gelas plastik sekali pakai).
                            </span>
                        </label>

                        <button type="submit"
                                class="w-full bg-eco-dark hover:bg-emerald-900 text-eco-cream font-bold px-8 py-3.5 rounded-2xl transition shadow-sm text-sm flex items-center justify-center gap-2 cursor-pointer">
                            <span>✓ Verifikasi & Terapkan Diskon Tumbler</span>
                        </button>
                    </form>
                </div>

                <!-- Kolom Kanan (5 Kolom): Daftar Voucher Aktif Milik Pelanggan (Siap Diklaim) -->
                <div class="lg:col-span-5 bg-white shadow-xs rounded-3xl border border-eco-sage/35 p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <div>
                            <h4 class="font-heading font-bold text-base text-eco-dark">
                                🎟️ Voucher Aktif Siap Klaim
                            </h4>
                            <p class="text-[11px] text-gray-500">
                                Klik kode untuk mengisi otomatis ke kolom verifikasi.
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-xs">
                            {{ $activeVouchers->count() }} Aktif
                        </span>
                    </div>

                    @if($activeVouchers->isEmpty())
                        <div class="py-8 px-4 text-center bg-eco-cream/40 rounded-2xl border border-dashed border-eco-sage/50">
                            <span class="text-3xl block mb-1">🥤</span>
                            <p class="text-xs font-bold text-eco-dark">Belum ada voucher aktif menunggu klaim</p>
                            <p class="text-[11px] text-gray-500 mt-1">
                                Saat warga menukar poin di menu Katalog Voucher, kodenya akan muncul di sini.
                            </p>
                        </div>
                    @else
                        <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                            @foreach($activeVouchers as $av)
                                @php
                                    $code = $av->redemption_code ?? $av->code ?? '-';
                                    $customerName = $av->user->name ?? $av->user_name ?? 'Warga Surabaya';
                                    $promoTitle = $av->voucher->title ?? $av->voucher_title ?? 'Voucher Diskon Eco-Cup';
                                @endphp
                                <div class="p-3.5 rounded-2xl bg-eco-cream/55 border border-eco-sage/35 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-bold text-xs text-eco-dark truncate">{{ $customerName }}</p>
                                        <p class="text-[11px] text-gray-600 truncate">{{ $promoTitle }}</p>
                                        <span class="inline-block mt-1 font-mono font-extrabold text-xs text-emerald-800 bg-white px-2 py-0.5 rounded-md border border-eco-sage/40">
                                            {{ $code }}
                                        </span>
                                    </div>
                                    <button type="button"
                                            onclick="document.getElementById('redemption_code').value = '{{ $code }}'; document.getElementById('redemption_code').focus();"
                                            class="px-3 py-1.5 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream font-bold text-[11px] shrink-0 transition cursor-pointer">
                                        Pilih &rarr;
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- 3. RIWAYAT PENGGUNAAN VOUCHER ECO-CUP DI KAFE -->
            <div class="bg-white shadow-xs rounded-3xl border border-eco-sage/35 p-6 sm:p-8 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">
                            🧾 Riwayat Klaim Voucher Tumbler (Eco-Cup)
                        </h3>
                        <p class="text-xs text-gray-500">
                            Catatan transaksi pelanggan yang telah menukarkan poin & membawa tumbler sendiri.
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                <th class="py-3 px-3">Waktu Klaim</th>
                                <th class="py-3 px-3">Pelanggan</th>
                                <th class="py-3 px-3">Promo Eco-Cup</th>
                                <th class="py-3 px-3">Kode Voucher</th>
                                <th class="py-3 px-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse($usedVouchers as $uv)
                                @php
                                    $code = $uv->redemption_code ?? $uv->code ?? '-';
                                    $customerName = $uv->user->name ?? $uv->user_name ?? 'Warga Surabaya';
                                    $promoTitle = $uv->voucher->title ?? $uv->voucher_title ?? 'Promo Eco-Cup';
                                    $claimedAt = $uv->used_at ?? $uv->updated_at ?? null;
                                @endphp
                                <tr class="hover:bg-eco-cream/40 transition">
                                    <td class="py-3.5 px-3 text-gray-500 whitespace-nowrap">
                                        {{ $claimedAt ? \Carbon\Carbon::parse($claimedAt)->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-3 font-bold text-eco-dark">
                                        {{ $customerName }}
                                    </td>
                                    <td class="py-3.5 px-3 text-gray-700">
                                        {{ $promoTitle }}
                                    </td>
                                    <td class="py-3.5 px-3 font-mono font-bold text-eco-dark">
                                        {{ $code }}
                                    </td>
                                    <td class="py-3.5 px-3 text-center">
                                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px]">
                                            ✓ Terpakai (BYOT)
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-gray-400">
                                        Belum ada riwayat klaim voucher Eco-Cup di kafe ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>