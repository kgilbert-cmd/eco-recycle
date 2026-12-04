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
                                <form action="{{ route('vouchers.redeem', $voucher->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs px-4 py-2 rounded-xl font-semibold transition shadow-sm" {{ auth()->user()->points < $voucher->points_required ? 'disabled opacity-50 cursor-not-allowed' : '' }}>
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
                <h3 class="font-heading font-bold text-xl text-eco-dark mb-4">Voucher Saya</h3>
                @if($myVouchers->isEmpty())
                    <p class="text-gray-500 text-sm">Anda belum memiliki voucher aktif.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($myVouchers as $item)
                            <div class="border border-eco-sage/40 rounded-2xl p-5 bg-eco-cream/40 relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-16 h-16 bg-eco-sage/20 rounded-bl-full pointer-events-none"></div>
                                <p class="text-xs text-gray-500 font-medium">{{ $item->voucher->title }}</p>
                                <h4 class="font-mono font-bold text-2xl text-eco-dark tracking-wider my-2">{{ $item->redemption_code }}</h4>
                                <div class="flex justify-between items-center mt-3 pt-2 border-t border-gray-200/60">
                                    <span class="text-xs px-3 py-1 rounded-full font-semibold {{ $item->status === 'aktif' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-gray-200 text-gray-600' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                    <span class="text-[10px] text-gray-400">{{ $item->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>