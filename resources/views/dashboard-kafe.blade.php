<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
            {{ __('Dashboard Mitra Kafe (Eco-Cup)') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-eco-cream min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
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

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-eco-sage/30 p-8">
                <div class="w-12 h-12 bg-eco-cream rounded-xl flex items-center justify-center text-eco-dark font-bold text-2xl mb-4">
                    ☕
                </div>
                <h3 class="font-heading font-bold text-2xl text-eco-dark mb-1">Verifikasi Kode Voucher Eco-Cup</h3>
                <p class="text-sm text-gray-600 mb-6">Masukkan kode voucher yang ditunjukkan pelanggan untuk memberikan potongan diskon pada transaksi penggunaan Eco-Cup.</p>

                <form action="{{ route('kafe.vouchers.use') }}" method="POST" class="flex flex-col sm:flex-row gap-4">
                    @csrf
                    <input type="text" name="redemption_code" class="w-full rounded-xl border-gray-300 focus:border-eco-sage focus:ring-eco-sage uppercase tracking-widest font-mono text-lg p-3 text-eco-dark" placeholder="Contoh: ECO-A1B2C3" required>
                    <button type="submit" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream font-semibold px-8 py-3 rounded-xl transition shadow-sm whitespace-nowrap text-sm">
                        Klaim Voucher
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>