<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
            {{ __('Dashboard Warga') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- HERO HEADER: SISI KIRI TEKS (HIJAU TUA) & SISI KANAN FOTO SAMPAH -->
            <div class="relative bg-eco-dark text-white rounded-3xl overflow-hidden shadow-lg border border-eco-sage/20">
                <div class="grid grid-cols-1 lg:grid-cols-12 min-h-[360px]">
                    
                    <!-- Sisi Kiri: Teks & Informasi Poin (Diubah dari col-span-7 menjadi col-span-5) -->
                    <div class="lg:col-span-5 p-8 md:p-10 flex flex-col justify-between relative z-10 bg-eco-dark">
                        <div>
                            <span class="text-xs uppercase tracking-widest text-eco-sage font-bold block mb-2">
                                Saldo Poin Eco-Recycle
                            </span>
                            <h3 class="font-heading text-4xl md:text-5xl font-bold text-white mb-2">
                                {{ auth()->user()->points ?? 0 }} <span class="text-xl font-normal text-eco-sage">Pts</span>
                            </h3>
                            <p class="text-sm text-eco-cream/90 leading-relaxed max-w-lg mt-3">
                                Setiap sampah yang Anda pilah dan setor membantu mengurangi penumpukan di TPA. Tukarkan poin Anda dengan voucher diskon di kafe mitra Eco-Cup terdekat.
                            </p>
                        </div>

                        <!-- Tombol Aksi Cepat -->
                        <div class="flex flex-wrap gap-3 mt-6 pt-4 border-t border-white/10">
                            <a href="{{ route('pickups.create') }}" class="bg-eco-sage hover:bg-emerald-600 text-eco-dark hover:text-white font-bold px-5 py-2.5 rounded-xl transition text-sm shadow-md">
                                + Setor Sampah
                            </a>
                            <a href="{{ route('vouchers.index') }}" class="bg-white/10 hover:bg-white/20 text-white font-semibold px-5 py-2.5 rounded-xl transition text-sm border border-white/20">
                                Tukar Poin
                            </a>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Foto Sampah TPA (Diubah dari col-span-5 menjadi col-span-7 agar foto meluas ke kiri) -->
                    <div class="lg:col-span-7 relative min-h-[220px] lg:min-h-full">
                        <!-- Ditambahkan object-left agar fokus foto ditarik lebih ke kiri -->
                        <img src="{{ asset('images/truck-gemini.jpg') }}" alt="Kondisi Sampah TPA" class="absolute inset-0 w-full h-full object-cover object-right">
                        
                        <!-- Overlay Gradasi Lembut dari Hijau Tua ke Foto -->
                        <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-eco-dark via-transparent via-5% to-transparent to-30%"></div>
                    </div>

                </div>
            </div>

            <!-- Kartu Navigasi Fitur Utama -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Modul Setor Sampah -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-eco-sage/30 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-eco-cream rounded-xl flex items-center justify-center text-eco-dark font-bold text-xl mb-4">
                            ♻️
                        </div>
                        <h4 class="font-heading font-semibold text-xl text-eco-dark mb-2">Penjemputan Sampah</h4>
                        <p class="text-sm text-gray-600">Ajukan penjemputan sampah anorganik Anda dan dapatkan poin otomatis setelah diverifikasi oleh kurir.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                        <a href="{{ route('pickups.index') }}" class="text-eco-dark font-semibold text-sm hover:underline flex items-center gap-1">
                            Lihat Riwayat Penjemputan &rarr;
                        </a>
                    </div>
                </div>

                <!-- Modul Eco-Cup Kafe -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-eco-sage/30 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-eco-cream rounded-xl flex items-center justify-center text-eco-dark font-bold text-xl mb-4">
                            ☕
                        </div>
                        <h4 class="font-heading font-semibold text-xl text-eco-dark mb-2">Katalog Eco-Cup & Reward</h4>
                        <p class="text-sm text-gray-600">Gunakan poin penjemputan sampah untuk klaim voucher potongan harga minuman menggunakan Eco-Cup di kafe favorit Anda.</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                        <a href="{{ route('vouchers.index') }}" class="text-eco-dark font-semibold text-sm hover:underline flex items-center gap-1">
                            Buka Katalog Voucher &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>