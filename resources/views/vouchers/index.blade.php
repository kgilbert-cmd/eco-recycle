<x-app-layout>
    <div class="pt-8 pb-12 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Baris Navigasi Atas -->
            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-stone-100 border border-stone-200 text-eco-dark text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

            <!-- Banner Judul & Saldo Poin -->
            <div class="p-6 sm:p-7 rounded-3xl bg-[#2E5339] text-[#F3EDE0] border border-[#2E5339] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="font-heading font-extrabold text-2xl sm:text-3xl tracking-tight">
                        Katalog Voucher &amp; Reward
                    </h1>
                    <p class="text-xs sm:text-sm text-[#F3EDE0]/80 mt-1">
                        Tukarkan poin hasil setoran sampahmu dengan promo menarik dari mitra kafe Eco-Recycle.
                    </p>
                </div>

                <div class="shrink-0 bg-white/10 border border-white/20 px-5 py-3 rounded-2xl text-left sm:text-right">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-eco-sage">
                        Saldo Poin Anda
                    </span>
                    <span class="font-heading font-extrabold text-2xl text-[#F3EDE0]">
                        {{ number_format(auth()->user()->points ?? 0, 0, ',', '.') }} <span class="text-sm font-semibold text-eco-sage">Pts</span>
                    </span>
                </div>
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Katalog Voucher Tersedia -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-eco-sage/30">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <h3 class="font-heading font-bold text-xl text-eco-dark">Tukar Poin Anda</h3>

                    <!-- Filter Dropdown Semua Kafe -->
                    <form method="GET" action="{{ route('vouchers.index') }}" class="flex items-center gap-2">
                        <label for="cafe_id" class="text-xs font-medium text-stone-500">Filter Kafe:</label>
                        <select name="cafe_id" id="cafe_id" onchange="this.form.submit()"
                            class="text-xs font-medium rounded-xl border border-stone-200 bg-eco-cream/40 pl-3.5 pr-9 py-2 text-eco-dark focus:outline-none focus:ring-2 focus:ring-eco-sage focus:border-eco-dark cursor-pointer">
                            <option value="">Semua Kafe</option>
                            @foreach($cafes as $cafe)
                                <option value="{{ $cafe->id }}" {{ request('cafe_id') == $cafe->id ? 'selected' : '' }}>
                                    {{ $cafe->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if($vouchers->isEmpty())
                    <div class="text-center py-10 px-4 border border-dashed border-stone-200 rounded-2xl bg-eco-cream/20">
                        <p class="text-sm text-stone-500">Belum ada voucher tersedia untuk pilihan kafe ini.</p>
                        @if(request('cafe_id'))
                            <a href="{{ route('vouchers.index') }}" class="inline-block mt-2 text-xs font-semibold text-eco-dark underline">
                                Tampilkan semua kafe
                            </a>
                        @endif
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($vouchers as $voucher)
                            <div class="border border-eco-sage/40 rounded-2xl p-5 flex flex-col justify-between bg-eco-cream/30 hover:border-eco-sage transition">
                                <div>
                                    <div class="flex justify-between items-start gap-2">
                                        <div>
                                            <h4 class="font-heading font-bold text-lg text-eco-dark">{{ $voucher->title }}</h4>
                                            <p class="text-[11px] font-semibold text-eco-dark/70 mt-0.5">
                                                {{ $voucher->cafe->name ?? 'Eco-Recycle Mitra' }}
                                                @if($voucher->valid_until)
                                                    • Berlaku hingga {{ $voucher->valid_until->translatedFormat('d F Y') }}
                                                @endif
                                            </p>
                                        </div>
                                        <span class="text-xs font-bold bg-eco-sage text-eco-dark px-2.5 py-1 rounded-lg shrink-0">
                                            {{ $voucher->points_required }} Pts
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-2.5 leading-relaxed">{{ $voucher->description }}</p>
                                </div>
                                <div class="mt-5 pt-3 border-t border-gray-100 flex justify-between items-center">
                                    <span class="text-xs font-semibold text-eco-dark">
                                        @if($voucher->promo_label)
                                            {{ $voucher->promo_label }}
                                        @elseif($voucher->discount_amount > 0)
                                            Diskon Rp {{ number_format($voucher->discount_amount, 0, ',', '.') }}
                                        @else
                                            Promo Spesial
                                        @endif
                                    </span>
                                    @if(in_array($voucher->id, $redeemedVoucherIds ?? []))
                                        <button type="button" disabled
                                                class="bg-stone-200 text-stone-500 border border-stone-300 text-xs px-4 py-2 rounded-xl font-semibold cursor-not-allowed">
                                            ✓ Sudah Ditukar
                                        </button>
                                    @else
                                        <form action="{{ route('vouchers.redeem', $voucher->id) }}" method="POST"
                                              class="form-redeem"
                                              data-title="{{ $voucher->title }}"
                                              data-required="{{ $voucher->points_required }}"
                                              data-saldo="{{ auth()->user()->points ?? 0 }}">
                                            @csrf
                                            <button type="submit" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs px-4 py-2 rounded-xl font-semibold transition shadow-sm cursor-pointer">
                                                Tukar Voucher
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Kode Voucher Milik Warga -->
            <div id="voucher-saya" class="bg-white p-6 rounded-2xl shadow-sm border border-eco-sage/30">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
                    <div class="flex items-center gap-3">
                        <h3 class="font-heading font-bold text-xl text-eco-dark">Voucher Saya</h3>
                        <span class="text-xs font-semibold text-[#F3EDE0] bg-[#2E5339] px-3 py-1 rounded-full">
                            {{ $myVouchers->count() }} Voucher
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- 2 Dropdown Filter (Kafe & Urutan Kedaluwarsa) -->
                        <form method="GET" action="{{ route('vouchers.index') }}#voucher-saya" class="flex flex-wrap items-center gap-2">
                            <!-- Pertahankan filter katalog atas jika sedang aktif -->
                            @if(request('cafe_id'))
                                <input type="hidden" name="cafe_id" value="{{ request('cafe_id') }}">
                            @endif

                            <select name="my_cafe_id" onchange="this.form.submit()"
                                    class="text-xs font-medium rounded-xl border border-stone-200 bg-eco-cream/40 pl-3.5 pr-9 py-2 text-eco-dark focus:outline-none focus:ring-2 focus:ring-eco-sage focus:border-eco-dark cursor-pointer">
                                <option value="">Semua Kafe</option>
                                @foreach($cafes as $cafe)
                                    <option value="{{ $cafe->id }}" {{ request('my_cafe_id') == $cafe->id ? 'selected' : '' }}>
                                        {{ $cafe->name }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="my_sort" onchange="this.form.submit()"
                                    class="text-xs font-medium rounded-xl border border-stone-200 bg-eco-cream/40 pl-3.5 pr-9 py-2 text-eco-dark focus:outline-none focus:ring-2 focus:ring-eco-sage focus:border-eco-dark cursor-pointer">
                                <option value="terdekat" {{ ($sortExpiry ?? 'terdekat') === 'terdekat' ? 'selected' : '' }}>
                                    Kedaluwarsa Terdekat
                                </option>
                                <option value="terjauh" {{ ($sortExpiry ?? 'terdekat') === 'terjauh' ? 'selected' : '' }}>
                                    Kedaluwarsa Terjauh
                                </option>
                            </select>
                        </form>

                        <!-- Tombol History Voucher Terpakai -->
                        <button type="button"
                                onclick="bukaHistoryVoucher()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 border border-stone-200 text-stone-700 text-xs font-bold transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            History ({{ $usedVouchers->count() }})
                        </button>
                    </div>
                </div>

                @if($myVouchers->isEmpty())
                    <div class="text-center py-10 px-4 border border-dashed border-stone-200 rounded-2xl bg-eco-cream/20">
                        <p class="text-sm text-stone-500">Tidak ada voucher aktif untuk filter yang dipilih.</p>
                        @if(request('my_cafe_id'))
                            <a href="{{ route('vouchers.index', array_filter(['cafe_id' => request('cafe_id')])) }}#voucher-saya"
                               class="inline-block mt-2 text-xs font-semibold text-eco-dark underline">
                                Tampilkan semua kafe
                            </a>
                        @endif
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($myVouchers as $item)
                            @php
                                $isExpired = $item->voucher->valid_until
                                    && $item->voucher->valid_until->lt(now()->startOfDay());
                            @endphp
                            <div class="group relative bg-[#F3EDE0]/50 border border-[#8BB882]/60 rounded-2xl overflow-hidden flex flex-col justify-between transition hover:border-[#2E5339] {{ $isExpired ? 'opacity-75 grayscale-[30%]' : '' }}">
                                <!-- Maskot Beno di Pojok Kanan Atas -->
                                <img src="{{ asset('images/beno maskot rmv bg.png') }}"
                                    alt="Beno Maskot"
                                    class="pointer-events-none select-none w-20 h-20 object-contain absolute -right-1 top-2 opacity-95 group-hover:scale-105 transition">

                                <!-- Bagian Atas Tiket (Krem Bersih) -->
                                <div class="p-5 pr-20">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-[#2E5339] bg-[#8BB882]/40 px-2.5 py-0.5 rounded-md mb-2">
                                        {{ $item->voucher->cafe->name ?? 'Eco-Recycle Reward' }}
                                    </span>
                                    <p class="text-xs text-stone-600 font-semibold leading-snug">
                                        {{ $item->voucher->title }}
                                    </p>
                                    <div class="flex items-center gap-2 mt-2.5">
                                        <h4 class="font-mono font-extrabold text-xl text-[#2E5339] tracking-wider">
                                            {{ $item->redemption_code }}
                                        </h4>
                                        <button type="button"
                                                onclick="salinKode('{{ $item->redemption_code }}', this)"
                                                title="Salin kode"
                                                class="p-1.5 rounded-lg bg-white border border-stone-200 text-stone-500 hover:text-[#2E5339] hover:border-[#2E5339]/40 transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Garis Sobekan & Footer Tiket (Hijau Tua #2E5339) -->
                                <div class="relative px-5 py-3 bg-[#2E5339] border-t-2 border-dashed border-[#F3EDE0]/50 flex justify-between items-center">
                                    <!-- Aksen Lekukan Tiket pas di garis -->
                                    <div class="absolute -left-2.5 -top-2.5 w-5 h-5 rounded-full bg-white border-r border-[#8BB882]/60"></div>
                                    <div class="absolute -right-2.5 -top-2.5 w-5 h-5 rounded-full bg-white border-l border-[#8BB882]/60"></div>

                                    @if($isExpired)
                                        <span class="text-[11px] px-2.5 py-0.5 rounded-full font-bold bg-rose-200 text-rose-800">
                                            Kedaluwarsa
                                        </span>
                                    @else
                                        <span class="text-[11px] px-2.5 py-0.5 rounded-full font-bold bg-[#8BB882] text-[#2E5339]">
                                            Aktif
                                        </span>
                                    @endif

                                    <span class="text-[10px] font-medium text-[#F3EDE0]/85">
                                        @if($item->voucher->valid_until)
                                            s.d. {{ $item->voucher->valid_until->format('d/m/Y') }}
                                        @else
                                            {{ $item->created_at->format('d/m/Y') }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
    @php
        $historyData = $usedVouchers->map(function ($item) {
            return [
                'code' => $item->redemption_code,
                'title' => $item->voucher->title ?? 'Voucher Eco-Cup',
                'cafe' => $item->voucher->cafe->name ?? 'Eco-Recycle Reward',
                'used_at' => $item->used_at
                    ? \Carbon\Carbon::parse($item->used_at)->format('d M Y, H:i')
                    : $item->updated_at->format('d M Y, H:i'),
            ];
        })->values();
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.form-redeem').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const title = this.dataset.title;
                const required = parseInt(this.dataset.required, 10);
                const saldo = parseInt(this.dataset.saldo, 10);

                if (saldo < required) {
                    const kurang = required - saldo;

                    Swal.fire({
                        showCancelButton: true,
                        buttonsStyling: false,
                        reverseButtons: true,
                        confirmButtonText: 'Setor Sampah',
                        cancelButtonText: 'Tutup',
                        width: '25rem',
                        html: `
                            <div class="text-center pt-1">
                                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-extrabold text-[#2E5339] tracking-tight">
                                    Poin Belum Cukup
                                </h3>
                                <p class="text-xs text-stone-500 mt-1">
                                    Untuk menukar <b>${title}</b>, kamu masih kurang <b>${kurang} Pts</b> lagi.
                                </p>
                                <div class="mt-4 bg-[#F3EDE0]/70 border border-stone-200/80 rounded-2xl p-3.5 text-left space-y-2 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-stone-500">Saldo Kamu</span>
                                        <span class="font-bold text-stone-800">${saldo} Pts</span>
                                    </div>
                                    <div class="flex items-center justify-between pt-2 border-t border-stone-200/80">
                                        <span class="text-stone-500">Poin Dibutuhkan</span>
                                        <span class="font-extrabold text-[#2E5339]">${required} Pts</span>
                                    </div>
                                </div>
                            </div>
                        `,
                        customClass: {
                            popup: 'rounded-3xl bg-[#FAF9F6] border border-stone-200 p-5 shadow-xl',
                            htmlContainer: '!m-0 !p-0',
                            actions: 'w-full grid grid-cols-2 gap-2.5 mt-5',
                            confirmButton: 'w-full py-2.5 px-4 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-[#F3EDE0] font-bold text-xs transition cursor-pointer',
                            cancelButton: 'w-full py-2.5 px-4 rounded-xl bg-white hover:bg-stone-100 text-stone-600 font-semibold text-xs border border-stone-200 transition cursor-pointer'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('pickups.create') }}";
                        }
                    });
                } else {
                    Swal.fire({
                        showCancelButton: true,
                        buttonsStyling: false,
                        reverseButtons: true,
                        confirmButtonText: 'Ya, Tukar!',
                        cancelButtonText: 'Batal',
                        width: '25rem',
                        html: `
                            <div class="text-center pt-1">
                                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-emerald-100 text-[#2E5339] flex items-center justify-center">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-extrabold text-[#2E5339] tracking-tight">
                                    Konfirmasi Penukaran
                                </h3>
                                <p class="text-xs text-stone-500 mt-1">
                                    Tukar <b>${required} Pts</b> dengan <b>${title}</b>?
                                </p>
                            </div>
                        `,
                        customClass: {
                            popup: 'rounded-3xl bg-[#FAF9F6] border border-stone-200 p-5 shadow-xl',
                            htmlContainer: '!m-0 !p-0',
                            actions: 'w-full grid grid-cols-2 gap-2.5 mt-5',
                            confirmButton: 'w-full py-2.5 px-4 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-[#F3EDE0] font-bold text-xs transition cursor-pointer',
                            cancelButton: 'w-full py-2.5 px-4 rounded-xl bg-white hover:bg-stone-100 text-stone-600 font-semibold text-xs border border-stone-200 transition cursor-pointer'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                }
            });
        });

        function salinKode(kode, btn) {
            navigator.clipboard.writeText(kode).then(() => {
                const iconAsli = btn.innerHTML;
                btn.innerHTML = `<svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;
                setTimeout(() => btn.innerHTML = iconAsli, 1500);
            });
        }

        const historyVouchersData = @json($historyData);

        function bukaHistoryVoucher() {
            const listHtml = historyVouchersData.length === 0
                ? `<div class="py-8 text-center text-xs text-stone-500 border border-dashed border-stone-200 rounded-2xl bg-white">
                       Belum ada voucher yang pernah digunakan.
                   </div>`
                : `<div class="space-y-2.5 max-h-80 overflow-y-auto pr-1 text-left">
                       ${historyVouchersData.map(v => `
                           <div class="p-3.5 rounded-2xl bg-white border border-stone-200 flex items-center justify-between gap-3">
                               <div class="min-w-0">
                                   <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-stone-500 bg-stone-100 px-2 py-0.5 rounded-md mb-1">
                                       ${v.cafe}
                                   </span>
                                   <p class="text-xs font-bold text-[#2E5339] truncate">${v.title}</p>
                                   <p class="text-[11px] font-mono text-stone-500 mt-0.5">${v.code}</p>
                               </div>
                               <div class="text-right shrink-0">
                                   <span class="inline-block text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-stone-200 text-stone-600">
                                       Digunakan
                                   </span>
                                   <p class="text-[10px] text-stone-400 mt-1">${v.used_at}</p>
                               </div>
                           </div>
                       `).join('')}
                   </div>`;

            Swal.fire({
                showCloseButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Tutup',
                buttonsStyling: false,
                width: '30rem',
                html: `
                    <div class="pt-1">
                        <h3 class="text-lg font-extrabold text-[#2E5339] text-center">History Voucher</h3>
                        <p class="text-xs text-stone-500 text-center mt-0.5 mb-4">Daftar voucher yang sudah pernah Anda gunakan di mitra kafe.</p>
                        ${listHtml}
                    </div>
                `,
                customClass: {
                    popup: 'rounded-3xl bg-[#FAF9F6] border border-stone-200 p-5',
                    htmlContainer: '!m-0 !p-0',
                    confirmButton: 'w-full mt-4 py-2.5 px-4 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-[#F3EDE0] font-bold text-xs transition cursor-pointer'
                }
            });
        }

    </script>
</x-app-layout>