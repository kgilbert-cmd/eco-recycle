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
        
        // Ambil daftar voucher yang sudah dipublikasikan oleh kafe ini
        $cafeVouchers = \App\Models\Voucher::where('cafe_id', auth()->id())
            ->where('points_required', '>', 0)
            ->latest()
            ->get();
    @endphp

    <x-slot name="header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-eco-dark rounded-3xl p-6 sm:p-7 shadow-sm">
                <div>
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-eco-sage/20 text-eco-sage border border-eco-sage/30 text-[10px] font-extrabold tracking-wider uppercase">
                            ☕ Mitra Kafe Eco-Cup
                        </span>
                        <span class="text-xs text-eco-cream/75 font-medium">Program Bring Your Own Tumbler (BYOT)</span>
                    </div>
                    <h2 class="font-heading font-extrabold text-3xl text-eco-cream leading-tight">
                        {{ Auth::user()->name }}
                    </h2>
                </div>

                <!-- Badge Dampak Zero-Waste (Glass Dark) -->
                <div class="inline-flex items-center gap-3 bg-white/10 border border-white/15 backdrop-blur-xs rounded-2xl px-4 py-3">
                    <div class="w-9 h-9 rounded-xl bg-eco-sage/20 flex items-center justify-center text-lg">
                        🥤
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-eco-sage">Dampak Zero-Waste Kafe</p>
                        <p class="text-sm font-extrabold text-eco-cream">
                            {{ $totalCups ?? 0 }} Cup Plastik Sekali Pakai Dicegah
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="pt-6 pb-14 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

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

                <!-- Kolom Kanan (5 Kolom): Daftar Voucher Aktif + QR Bawa Tumbler -->
                <div class="lg:col-span-5 space-y-6">
                    <!-- Kartu Voucher Aktif Siap Klaim -->
                    <div class="bg-white shadow-xs rounded-3xl border border-eco-sage/35 p-6 space-y-4">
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

                    <!-- Kartu QR Code Bawa Tumbler -->
                    <div class="bg-white shadow-xs rounded-3xl border border-eco-sage/35 p-5 flex flex-col justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-eco-cream text-eco-dark flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 12a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1v-4zm12-12a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V4zm-1 11h2m0 0v2m0-2h2m-4 4h2m2 0h2m-2-2v2" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-heading font-bold text-sm text-eco-dark">QR Bawa Tumbler Sendiri</h4>
                                <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">
                                    Promo aktif saat ini:
                                    <span class="font-bold text-emerald-800">
                                        {{ auth()->user()->tumbler_promo_title ?? 'Belum diatur' }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button"
                                    onclick="aturPromoQr()"
                                    class="py-2.5 px-3 rounded-xl bg-eco-cream hover:bg-eco-sage/30 border border-eco-sage/60 text-eco-dark text-xs font-bold transition cursor-pointer">
                                Atur Promo
                            </button>

                            <button type="button"
                                    onclick="tampilkanQrKafe()"
                                    class="py-2.5 px-3 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs font-bold transition cursor-pointer flex items-center justify-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                </svg>
                                Tampilkan QR
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2.5. KELOLA VOUCHER KAFE (TAMBAH, EDIT, HAPUS) -->
            <div class="bg-white shadow-xs rounded-3xl border border-eco-sage/35 p-6 sm:p-8 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">
                            🎟️ Kelola Voucher Katalog Kafe
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Tambahkan promo khusus kafe Anda yang bisa ditukar warga dengan poin di halaman Katalog Voucher.
                        </p>
                    </div>
                    <button type="button"
                            onclick="bukaModalTambahVoucher()"
                            class="px-4 py-2.5 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs font-bold transition cursor-pointer shrink-0">
                        + Tambah Voucher
                    </button>
                </div>

                @if(($cafeVouchers ?? collect())->isEmpty())
                    <div class="py-8 px-4 text-center bg-eco-cream/40 rounded-2xl border border-dashed border-eco-sage/50">
                        <p class="text-xs font-bold text-eco-dark">Belum ada voucher yang dipublikasikan</p>
                        <p class="text-[11px] text-gray-500 mt-1">
                            Klik tombol <strong>+ Tambah Voucher</strong> di atas untuk membuat promo pertama kafe Anda.
                        </p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($cafeVouchers as $v)
                            <div class="border border-eco-sage/40 rounded-2xl p-4 bg-eco-cream/30 flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-heading font-bold text-base text-eco-dark">{{ $v->title }}</h4>
                                        <span class="text-[11px] font-bold bg-eco-sage text-eco-dark px-2.5 py-0.5 rounded-lg shrink-0">
                                            {{ $v->points_required }} Pts
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1.5 leading-relaxed">{{ $v->description }}</p>
                                    <div class="flex flex-wrap items-center gap-2 mt-3 text-[11px]">
                                        <span class="font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-md">
                                            {{ $v->promo_label ?: 'Promo Spesial' }}
                                        </span>
                                        @if($v->valid_until)
                                            <span class="text-stone-500">
                                                Berlaku hingga <strong>{{ $v->valid_until->translatedFormat('d F Y') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 pt-3 border-t border-stone-200/70">
                                    @php
                                        $editData = [
                                            'id' => $v->id,
                                            'title' => $v->title,
                                            'description' => $v->description,
                                            'points_required' => $v->points_required,
                                            'promo_label' => $v->promo_label,
                                            'valid_until' => $v->valid_until ? $v->valid_until->format('Y-m-d') : '',
                                        ];
                                    @endphp
                                    <button type="button"
                                            onclick='bukaModalEditVoucher(@json($editData))'
                                            class="px-3 py-1.5 rounded-lg bg-white hover:bg-stone-100 border border-stone-200 text-eco-dark text-xs font-semibold transition cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('cafe.vouchers.destroy', $v->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus voucher ini dari katalog warga?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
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

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        let qrTimerInterval = null;

        function tampilkanQrKafe() {
            const namaKafe = @json(auth()->user()->name);
            const promoAktif = @json(auth()->user()->tumbler_promo_title ?? 'Belum diatur');
            const baseUrl = @json(url('/tumbler/claim/' . auth()->id()));
            const promoParam = @json(urlencode(auth()->user()->tumbler_promo_title ?? 'default'));

            const buatTokenAcak = () => Math.random().toString(36).substring(2, 10).toUpperCase();
            const buatUrlQr = (token, exp) => `${baseUrl}?promo=${promoParam}&token=${token}&exp=${exp}`;

            let sisaWaktu = 60;

            const renderQrBaru = () => {
                const container = document.getElementById('cafe-qrcode');
                if (!container) return;

                container.innerHTML = ''; // hapus QR lama
                const token = buatTokenAcak();
                const exp = Math.floor(Date.now() / 1000) + 60; // kedaluwarsa 60 detik
                const qrData = buatUrlQr(token, exp);

                new QRCode(container, {
                    text: qrData,
                    width: 192,
                    height: 192,
                    colorDark: '#2E5339',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });

                const tokenLabel = document.getElementById('qr-token-label');
                if (tokenLabel) tokenLabel.textContent = token;
                sisaWaktu = 60;
            };

            Swal.fire({
                showCloseButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Tutup',
                buttonsStyling: false,
                width: '24rem',
                html: `
                    <div class="text-center pt-1">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-[#2E5339] bg-[#8BB882]/40 px-2.5 py-0.5 rounded-full mb-2">
                            Program Bawa Tumbler
                        </span>
                        <h3 class="text-lg font-extrabold text-[#2E5339]">${namaKafe}</h3>
                        <p class="text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-1.5 mt-2 inline-block">
                            Promo: ${promoAktif}
                        </p>
                        <p class="text-xs text-stone-500 mt-2 mb-3">
                            Scan sebelum waktu habis. QR otomatis berubah setiap 60 detik.
                        </p>
                        <div class="bg-white border border-stone-200 rounded-2xl p-4 inline-flex items-center justify-center mx-auto">
                            <div id="cafe-qrcode"></div>
                        </div>
                        <div class="mt-3 flex items-center justify-center gap-2 text-xs text-stone-600">
                            <span>Kode: <strong id="qr-token-label" class="font-mono text-[#2E5339]">-</strong></span>
                            <span>•</span>
                            <span>Refresh dalam <strong id="qr-countdown" class="text-rose-600 font-mono">60</strong>d</span>
                        </div>
                    </div>
                `,
                didOpen: () => {
                    renderQrBaru();

                    if (qrTimerInterval) clearInterval(qrTimerInterval);
                    qrTimerInterval = setInterval(() => {
                        sisaWaktu--;
                        const countdownEl = document.getElementById('qr-countdown');
                        if (countdownEl) countdownEl.textContent = sisaWaktu;

                        if (sisaWaktu <= 0) {
                            renderQrBaru();
                        }
                    }, 1000);
                },
                willClose: () => {
                    if (qrTimerInterval) {
                        clearInterval(qrTimerInterval);
                        qrTimerInterval = null;
                    }
                },
                customClass: {
                    popup: 'rounded-3xl bg-[#FAF9F6] border border-stone-200 p-5',
                    htmlContainer: '!m-0 !p-0',
                    confirmButton: 'w-full mt-4 py-2.5 px-4 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-[#F3EDE0] font-bold text-xs transition cursor-pointer'
                }
            });
        }

        function aturPromoQr() {
            const promoSaatIni = @json(auth()->user()->tumbler_promo_title ?? '');
            const actionUrl = @json(route('kafe.tumbler.promo.update'));
            const csrfToken = @json(csrf_token());

            Swal.fire({
                showCloseButton: true,
                showConfirmButton: false,
                width: '24rem',
                html: `
                    <form action="${actionUrl}" method="POST" class="text-left pt-1 space-y-4">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <div class="text-center">
                            <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-[#2E5339] bg-[#8BB882]/40 px-2.5 py-0.5 rounded-full mb-2">
                                Pengaturan Promo QR
                            </span>
                            <h3 class="text-lg font-extrabold text-[#2E5339]">Promo Bawa Tumbler</h3>
                            <p class="text-xs text-stone-500 mt-1">
                                Tulis voucher yang otomatis didapat pelanggan saat scan QR kafe ini.
                            </p>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">
                                Nama / Isi Promo Voucher
                            </label>
                            <input type="text"
                                   name="tumbler_promo_title"
                                   value="${promoSaatIni}"
                                   placeholder="Contoh: Diskon Kopi 10% (BYOT)"
                                   required
                                   class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm text-[#2E5339] focus:border-[#2E5339] focus:ring-[#2E5339] bg-white">
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-[#F3EDE0] font-bold text-xs transition cursor-pointer">
                            Simpan Promo
                        </button>
                    </form>
                `,
                customClass: {
                    popup: 'rounded-3xl bg-[#FAF9F6] border border-stone-200 p-5',
                    htmlContainer: '!m-0 !p-0'
                }
            });
        }
        function bukaModalTambahVoucher() {
            const actionUrl = @json(route('cafe.vouchers.store'));
            const csrfToken = @json(csrf_token());
            const minDate = @json(now()->toDateString());

            Swal.fire({
                showCloseButton: true,
                showConfirmButton: false,
                width: '28rem',
                html: `
                    <form action="${actionUrl}" method="POST" class="text-left pt-1 space-y-3">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <div class="text-center mb-2">
                            <h3 class="text-lg font-extrabold text-[#2E5339]">Tambah Voucher Baru</h3>
                            <p class="text-xs text-stone-500">Isi detail promo bebas sesuai kebutuhan kafe Anda.</p>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Nama Voucher</label>
                            <input type="text" name="title" required placeholder="Contoh: Buy 1 Get 1 Americano"
                                   class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Label Promo</label>
                                <input type="text" name="promo_label" required placeholder="Buy 1 Get 1 / Diskon 20%"
                                       class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Poin Dibutuhkan</label>
                                <input type="number" name="points_required" min="1" required placeholder="200"
                                       class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Berlaku Hingga</label>
                            <input type="date" name="valid_until" min="${minDate}" required
                                   class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Deskripsi & Syarat</label>
                            <textarea name="description" rows="3" required placeholder="Contoh: Berlaku untuk pembelian minuman dengan tumbler pribadi di semua jam operasional."
                                      class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white"></textarea>
                        </div>

                        <button type="submit"
                                class="w-full mt-2 py-2.5 px-4 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-[#F3EDE0] font-bold text-xs transition cursor-pointer">
                            Publikasikan Voucher
                        </button>
                    </form>
                `,
                customClass: {
                    popup: 'rounded-3xl bg-[#FAF9F6] border border-stone-200 p-5',
                    htmlContainer: '!m-0 !p-0'
                }
            });
        }

        function bukaModalEditVoucher(voucher) {
            const csrfToken = @json(csrf_token());
            const actionUrl = `/mitra-kafe/vouchers/${voucher.id}`;
            const esc = (str) => String(str ?? '').replace(/"/g, '&quot;');

            Swal.fire({
                showCloseButton: true,
                showConfirmButton: false,
                width: '28rem',
                html: `
                    <form action="${actionUrl}" method="POST" class="text-left pt-1 space-y-3">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="PUT">
                        <div class="text-center mb-2">
                            <h3 class="text-lg font-extrabold text-[#2E5339]">Edit Voucher</h3>
                            <p class="text-xs text-stone-500">Perbarui detail promo voucher kafe Anda.</p>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Nama Voucher</label>
                            <input type="text" name="title" value="${esc(voucher.title)}" required
                                   class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Label Promo</label>
                                <input type="text" name="promo_label" value="${esc(voucher.promo_label)}" required
                                       class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Poin Dibutuhkan</label>
                                <input type="number" name="points_required" min="1" value="${esc(voucher.points_required)}" required
                                       class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Berlaku Hingga</label>
                            <input type="date" name="valid_until" value="${esc(voucher.valid_until)}" required
                                   class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1">Deskripsi & Syarat</label>
                            <textarea name="description" rows="3" required
                                      class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm text-[#2E5339] bg-white">${voucher.description ?? ''}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full mt-2 py-2.5 px-4 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-[#F3EDE0] font-bold text-xs transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </form>
                `,
                customClass: {
                    popup: 'rounded-3xl bg-[#FAF9F6] border border-stone-200 p-5',
                    htmlContainer: '!m-0 !p-0'
                }
            });
        }

    </script>
</x-app-layout>