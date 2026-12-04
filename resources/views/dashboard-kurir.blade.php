<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
            {{ __('Dashboard Mitra Kurir / Bank Sampah') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-eco-sage/30 p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="text-xs uppercase tracking-widest text-eco-sage font-bold">Mitra Bank Sampah</span>
                    <h3 class="font-heading text-3xl font-bold text-eco-dark mt-1">Selamat Datang, Kurir!</h3>
                    <p class="text-gray-600 text-sm mt-2 max-w-xl">Kelola dan selesaikan permintaan penjemputan sampah dari warga di wilayah kerja Anda untuk mengalokasikan poin otomatis.</p>
                </div>
                <a href="{{ route('kurir.pickups.index') }}" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream font-semibold px-6 py-3 rounded-xl transition shadow-sm text-sm whitespace-nowrap">
                    Buka Antrean Penjemputan &rarr;
                </a>
            </div>
        </div>
    </div>
</x-app-layout>