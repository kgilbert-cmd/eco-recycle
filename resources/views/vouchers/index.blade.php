<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
                {{ __('Katalog Voucher & Reward') }}
            </h2>
            <div class="bg-eco-dark text-eco-cream px-4 py-1.5 rounded-full font-bold text-sm shadow-sm">
                Saldo Poin: {{ auth()->user()->points ?? 0 }} Pts
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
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
                <h3 class="font-heading font-bold text-xl text-eco-dark mb-4">Tukar Poin Anda</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($vouchers as $voucher)
                        <div class="border border-eco-sage/40 rounded-2xl p-5 flex flex-col justify-between bg-eco-cream/30 hover:border-eco-sage transition">
                            <div>
                                <div class="flex justify-between items-start gap-2">
                                    <h4 class="font-heading font-bold text-lg text-eco-dark">{{ $voucher->title }}</h4>
                                    <span class="text-xs font-bold bg-eco-sage text-eco-dark px-2.5 py-1 rounded-lg shrink-0">
                                        {{ $voucher->points_required }} Pts
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600 mt-2 leading-relaxed">{{ $voucher->description }}</p>
                            </div>
                            <div class="mt-5 pt-3 border-t border-gray-100 flex justify-between items-center">
                                <span class="text-xs font-semibold text-eco-dark">Diskon Rp {{ number_format($voucher->discount_amount, 0, ',', '.') }}</span>
                                <form action="{{ route('vouchers.redeem', $voucher->id) }}" method="POST"
                                      class="form-redeem"
                                      data-title="{{ $voucher->title }}"
                                      data-required="{{ $voucher->points_required }}"
                                      data-saldo="{{ auth()->user()->points ?? 0 }}">
                                    @csrf
                                    <button type="submit" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs px-4 py-2 rounded-xl font-semibold transition shadow-sm">
                                        Tukar Voucher
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Kode Voucher Milik Warga -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-eco-sage/30">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-heading font-bold text-xl text-eco-dark">Voucher Saya</h3>
                    @if(!$myVouchers->isEmpty())
                        <span class="text-xs font-semibold text-[#F3EDE0] bg-[#2E5339] px-3 py-1 rounded-full">
                            {{ $myVouchers->count() }} Voucher
                        </span>
                    @endif
                </div>

                @if($myVouchers->isEmpty())
                    <p class="text-gray-500 text-sm">Anda belum memiliki voucher aktif.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($myVouchers as $item)
                            <div class="group relative bg-[#F3EDE0]/50 border border-[#8BB882]/60 rounded-2xl overflow-hidden flex flex-col justify-between transition hover:border-[#2E5339]">
                                <!-- Maskot Beno di Pojok Kanan Atas -->
                                <img src="{{ asset('images/beno maskot rmv bg.png') }}"
                                    alt="Beno Maskot"
                                    class="pointer-events-none select-none w-20 h-20 object-contain absolute -right-1 top-2 opacity-95 group-hover:scale-105 transition">

                                <!-- Bagian Atas Tiket (Krem Bersih) -->
                                <div class="p-5 pr-20">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-[#2E5339] bg-[#8BB882]/40 px-2.5 py-0.5 rounded-md mb-2">
                                        Eco-Recycle Reward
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

                                    <span class="text-[11px] px-2.5 py-0.5 rounded-full font-bold {{ $item->status === 'aktif' ? 'bg-[#8BB882] text-[#2E5339]' : 'bg-stone-200 text-stone-600' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                    <span class="text-[10px] font-medium text-[#F3EDE0]/85">
                                        {{ $item->created_at->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>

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
    </script>
</x-app-layout>