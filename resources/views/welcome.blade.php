<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eco-Recycle Surabaya — Pilah Sampah, Kurangi Beban TPA Benowo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo baru rmv bg.png') }}">

    <!-- Fonts: Outfit (Heading Modern & Ramah) + DM Sans (Body Bersih) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:600,700,800|dm-sans:400,500,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }
        h1, h2, h3, h4, .font-heading {
            font-family: 'Outfit', sans-serif;
        }


    .eco-section-bg {
        position: absolute; /* Menempel di halaman, BUKAN ikut layar saat di-scroll */
        top: 0;
        left: 0;
        right: 0;
        bottom: 0; /* Otomatis memanjang dari paling atas sampai footer paling bawah */
        overflow: hidden;
        pointer-events: none;
        z-index: 0; /* Di atas background, tapi di belakang teks/tombol (z-10) */
    }

    .eco-section-float {
        position: absolute;
        top: -80px;
        border-radius: 9999px;
        animation-name: ecoPageFall;
        animation-timing-function: linear;
        animation-iteration-count: infinite;
    }

    @keyframes ecoPageFall {
        0% {
            top: -5%;
            transform: rotate(0deg);
            opacity: 0;
        }
        5% {
            opacity: 0.65;
        }
        95% {
            opacity: 0.65;
        }
        100% {
            top: 102%; /* Jatuh full sampai melewati footer paling bawah */
            transform: rotate(360deg);
            opacity: 0;
        }
    }

    body {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' style='font-size:24px'><text y='24'>🍃</text></svg>") 4 4, auto;
        }

        /* Saat hover tombol atau link, berubah jadi icon daur ulang */
        a, button, [role="button"], select, input[type="range"] {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' style='font-size:24px'><text y='24'>♻️</text></svg>") 12 12, pointer;
        }
</style>
@include('partials.cursor')
</head>
<body class="relative bg-eco-cream text-eco-dark antialiased selection:bg-eco-sage selection:text-eco-dark">

    @php
        $topLeaders = collect();
        $totalWarga = 0;
        $totalKgTerkumpul = 0;
        try {
            $isLaunchMonth = (now()->year === 2026 && now()->month === 12);

            if ($isLaunchMonth) {
                $topLeaders = \App\Models\User::where('role', 'pribadi')
                    ->orderByDesc('total_points')
                    ->take(3)
                    ->get()
                    ->map(function ($u) {
                        $u->display_points = (int) ($u->total_points ?? 0);
                        return $u;
                    });
            } else {
                $monthlyPointsMap = \Illuminate\Support\Facades\DB::table('pickups')
                    ->whereIn('status', ['selesai', 'completed', 'Selesai', 'Completed'])
                    ->whereMonth('updated_at', now()->month)
                    ->whereYear('updated_at', now()->year)
                    ->select('user_id', \Illuminate\Support\Facades\DB::raw('SUM(estimated_weight * 100) as monthly_points'))
                    ->groupBy('user_id')
                    ->pluck('monthly_points', 'user_id');

                $topLeaders = \App\Models\User::where('role', 'pribadi')
                    ->get()
                    ->map(function ($u) use ($monthlyPointsMap) {
                        $u->display_points = (int) ($monthlyPointsMap[$u->id] ?? 0);
                        return $u;
                    })
                    ->sortByDesc('display_points')
                    ->take(3)
                    ->values();
            }

            $totalWarga = \App\Models\User::where('role', 'pribadi')->count();
            $totalKgTerkumpul = \App\Models\Pickup::whereIn('status', ['completed', 'selesai'])->sum('estimated_weight');
        } catch (\Throwable $e) {
            $topLeaders = collect();
        }
    @endphp

    <!-- NAVBAR FREEZE (TETAP MENEMPEL DI ATAS SAAT DI-SCROLL KE BAWAH) -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-eco-dark/95 backdrop-blur-md border-b border-white/10 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-2xl bg-eco-sage flex items-center justify-center shadow-sm overflow-hidden group-hover:scale-105 transition">
                    <img src="{{ asset('images/logo baru rmv bg.png') }}"
                        alt="Logo Eco-Recycle"
                        class="w-full h-full object-contain p-1">
                </div>
                <div>
                    <span class="font-heading font-extrabold text-lg sm:text-xl tracking-tight text-white block leading-none">
                        Eco-Recycle
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-eco-sage">
                        Surabaya
                    </span>
                </div>
            </a>

            <!-- Menu Navigasi Desktop -->
            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-eco-cream/85">
                <a href="#tentang" class="hover:text-eco-sage transition">Apa itu Eco-Recycle?</a>
                <a href="#program" class="hover:text-eco-sage transition">Program 3R</a>
                <a href="#tarif-poin" class="hover:text-eco-sage transition">Tarif Poin</a>
                <a href="#leaderboard" class="hover:text-eco-sage transition">Leaderboard</a>
                <a href="#mitra-kafe" class="hover:text-eco-sage transition">Mitra Kafe</a>
            </nav>

            <!-- Tombol Auth -->
            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 rounded-xl bg-eco-sage hover:bg-emerald-500 text-eco-dark font-bold text-xs sm:text-sm transition shadow-sm">
                        <span>Ke Dashboard Saya</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="px-3.5 sm:px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-eco-cream hover:bg-white/10 transition">
                            Masuk
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 sm:px-5 py-2.5 rounded-xl bg-eco-sage hover:bg-emerald-500 text-eco-dark font-bold text-xs sm:text-sm transition shadow-sm">
                            Daftar Warga
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- BAGIAN 1: FULL-SCREEN HERO SECTION (LEBIH RAME & DINAMIS) -->
    <div class="relative min-h-screen pt-16 sm:pt-20 flex flex-col justify-between bg-eco-dark text-white">

        <!-- Wrapper Background Taman Hijau + Dekorasi Cahaya Halus -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <img src="{{ asset('images/foto hijau.png') }}"
                 onerror="this.style.display='none'"
                 alt="Lingkungan Hijau Bersih Kota Surabaya"
                 class="w-full h-full object-cover object-center opacity-75 scale-105">
            <div class="absolute inset-0 bg-gradient-to-br from-eco-dark/95 via-eco-dark/85 to-emerald-950/75"></div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-eco-sage/15 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 -left-24 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl"></div>
        </div>

        <!-- KONTEN UTAMA HERO -->
        <main class="relative z-20 flex-1 flex items-center pt-16 sm:pt-24 pb-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

                    <!-- Kolom Kiri: Headline, CTA & Keunggulan Utama -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-bold text-eco-sage">
                            <span class="w-2 h-2 rounded-full bg-eco-sage animate-ping"></span>
                            <span>🌱 Gerakan Pemilahan Sampah Warga Surabaya</span>
                        </div>

                        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-[3.4rem] leading-[1.12] tracking-tight text-white">
                            Pilah dari Rumah, Ubah Jadi Poin & <span class="text-eco-sage">Jaga Asrinya Surabaya.</span>
                        </h1>

                        <p class="text-sm sm:text-base text-eco-cream/85 leading-relaxed max-w-2xl">
                            Kelola kemasan plastik, kardus, logam, dan kaca secara terjadwal. Ajukan penjemputan kurir ke rumah (7–20 kg) atau antar ke <strong>Eco-Hub Surabaya Barat</strong> yang terintegrasi menuju <strong>TPA Benowo</strong>, lalu tukarkan poinmu di kafe mitra!
                        </p>

                        <!-- Tombol Aksi -->
                        <div class="flex flex-wrap items-center gap-3.5 pt-1">
                            @auth
                                <a href="{{ route('pickups.create') }}" class="px-7 py-3.5 rounded-2xl bg-eco-sage hover:bg-emerald-500 text-eco-dark font-extrabold text-sm sm:text-base transition shadow-lg">
                                    🚚 Ajukan Setor Sampah
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="px-7 py-3.5 rounded-2xl bg-eco-sage hover:bg-emerald-500 text-eco-dark font-extrabold text-sm sm:text-base transition shadow-lg">
                                    🚀 Mulai Setor Sekarang
                                </a>
                            @endauth

                            <a href="#tentang" class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm sm:text-base border border-white/20 transition">
                                Pelajari Eco-Recycle &darr;
                            </a>
                        </div>

                        <!-- Baris Info Rame: Keunggulan & Sesi Layanan -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-white/15">
                            <div class="flex items-center gap-3 bg-white/5 border border-white/10 rounded-2xl p-3">
                                <span class="text-xl">⏰</span>
                                <div>
                                    <p class="text-xs font-bold text-white">2 Sesi Jemput</p>
                                    <p class="text-[11px] text-eco-cream/70">Pagi & Sore Terjadwal</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 bg-white/5 border border-white/10 rounded-2xl p-3">
                                <span class="text-xl">⚖️</span>
                                <div>
                                    <p class="text-xs font-bold text-white">Timbang Transparan</p>
                                    <p class="text-[11px] text-eco-cream/70">Poin Otomatis Masuk</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 bg-white/5 border border-white/10 rounded-2xl p-3">
                                <span class="text-xl">☕</span>
                                <div>
                                    <p class="text-xs font-bold text-white">Voucher Kafe Mitra</p>
                                    <p class="text-[11px] text-eco-cream/70">Diskon Minuman Eco-Cup</p>
                                </div>
                            </div>
                        </div>

                        <!-- DERETAN BRAND KAFE MITRA (ECO-CUP) -->
                        <div class="mt-6 pt-5 border-t border-white/15">
                            <p class="text-[11px] font-bold uppercase tracking-widest text-eco-sage/90 mb-4">
                                ☕ Partner Resmi Eco-Cup
                            </p>
                            <div class="flex flex-wrap items-start gap-4 sm:gap-5">

                                <!-- Fore Coffee -->
                                <div class="flex flex-col items-center gap-2 w-[72px] text-center group">
                                    <div class="w-14 h-14 rounded-full bg-white p-1 border-2 border-white/30 shadow-md overflow-hidden flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                                        <img src="{{ asset('images/cafes/logo-fore.png') }}" alt="Fore Coffee" class="w-full h-full object-cover rounded-full" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span class="hidden w-full h-full items-center justify-center rounded-full bg-emerald-100 text-eco-dark font-extrabold text-sm">FC</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/90 leading-tight">Fore Coffee</span>
                                </div>

                                <!-- Titik Koma -->
                                <div class="flex flex-col items-center gap-2 w-[72px] text-center group">
                                    <div class="w-14 h-14 rounded-full bg-white p-1 border-2 border-white/30 shadow-md overflow-hidden flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                                        <img src="{{ asset('images/cafes/logo-titik-koma-cafe.png') }}" alt="Titik Koma" class="w-full h-full object-cover rounded-full" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span class="hidden w-full h-full items-center justify-center rounded-full bg-orange-100 text-eco-dark font-extrabold text-sm">TK</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/90 leading-tight">Titik Koma</span>
                                </div>

                                <!-- Kopi Kenangan -->
                                <div class="flex flex-col items-center gap-2 w-[72px] text-center group">
                                    <div class="w-14 h-14 rounded-full bg-white p-1 border-2 border-white/30 shadow-md overflow-hidden flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                                        <img src="{{ asset('images/cafes/logo-kopken.png') }}" alt="Kopi Kenangan" class="w-full h-full object-cover rounded-full" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span class="hidden w-full h-full items-center justify-center rounded-full bg-amber-100 text-eco-dark font-extrabold text-sm">KK</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/90 leading-tight">Kopi Kenangan</span>
                                </div>

                                <!-- Tomoro Coffee -->
                                <div class="flex flex-col items-center gap-2 w-[72px] text-center group">
                                    <div class="w-14 h-14 rounded-full bg-white p-1 border-2 border-white/30 shadow-md overflow-hidden flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                                        <img src="{{ asset('images/cafes/logo-tomoro.png') }}" alt="Tomoro Coffee" class="w-full h-full object-cover rounded-full" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span class="hidden w-full h-full items-center justify-center rounded-full bg-rose-100 text-eco-dark font-extrabold text-sm">TC</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/90 leading-tight">Tomoro Coffee</span>
                                </div>

                                <!-- Janji Jiwa -->
                                <div class="flex flex-col items-center gap-2 w-[72px] text-center group">
                                    <div class="w-14 h-14 rounded-full bg-white p-1 border-2 border-white/30 shadow-md overflow-hidden flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                                        <img src="{{ asset('images/cafes/logo-janji-jiwa.png') }}" alt="Janji Jiwa" class="w-full h-full object-cover rounded-full" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span class="hidden w-full h-full items-center justify-center rounded-full bg-lime-100 text-eco-dark font-extrabold text-sm">JJ</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/90 leading-tight">Janji Jiwa</span>
                                </div>

                                <!-- Point Coffee -->
                                <div class="flex flex-col items-center gap-2 w-[72px] text-center group">
                                    <div class="w-14 h-14 rounded-full bg-white p-1 border-2 border-white/30 shadow-md overflow-hidden flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                                        <img src="{{ asset('images/cafes/logo-point-coffee.png') }}" alt="Point Coffee" class="w-full h-full object-cover rounded-full" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span class="hidden w-full h-full items-center justify-center rounded-full bg-teal-100 text-eco-dark font-extrabold text-sm">PC</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/90 leading-tight">Point Coffee</span>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- Kolom Kanan: Kartu Dampak & Info Pos Drop-off -->
                    <div class="lg:col-span-5 space-y-4">
                        <!-- Kartu Utama Pos Drop-off -->
                        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 space-y-4 shadow-2xl">
                            <div class="flex items-center justify-between border-b border-white/15 pb-3.5">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-eco-sage block">Titik Drop-off Resmi</span>
                                    <h3 class="font-heading font-bold text-lg text-white mt-0.5">Eco-Hub Surabaya Barat</h3>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-eco-sage/20 text-eco-sage border border-eco-sage/40 text-xs font-bold">
                                    07.00 – 17.00
                                </span>
                            </div>

                            <p class="text-xs sm:text-sm text-eco-cream/85 leading-relaxed">
                                📍 <strong>Jl. Raya Lontar No. 128, Kec. Sambikerep</strong> — Jalur utama pemilahan Surabaya Barat yang terhubung langsung ke sistem pengelolaan <strong>TPA Benowo</strong>.
                            </p>

                            <div class="grid grid-cols-3 gap-2.5">
                                <div class="p-3 rounded-2xl bg-eco-dark/65 border border-white/10 text-center">
                                    <span class="font-heading font-extrabold text-base sm:text-lg text-white block">7–20 kg</span>
                                    <span class="text-[10px] sm:text-[11px] text-eco-cream/70">Pickup Kurir</span>
                                </div>
                                <div class="p-3 rounded-2xl bg-eco-dark/65 border border-white/10 text-center">
                                    <span class="font-heading font-extrabold text-base sm:text-lg text-eco-sage block">100 kg</span>
                                    <span class="text-[10px] sm:text-[11px] text-eco-cream/70">Drop-off Hub</span>
                                </div>
                                <div class="p-3 rounded-2xl bg-eco-dark/65 border border-white/10 text-center">
                                    <span class="font-heading font-extrabold text-base sm:text-lg text-white block">800 Pts</span>
                                    <span class="text-[10px] sm:text-[11px] text-eco-cream/70">Maks / kg</span>
                                </div>
                            </div>

                            <!-- Mini Live Dampak Komunitas -->
                            <div class="pt-3 border-t border-white/15 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-500/20 text-eco-sage font-bold">LIVE</span>
                                    <span class="text-eco-cream/80">Kontribusi Komunitas Surabaya:</span>
                                </div>
                                <span class="font-heading font-bold text-white">
                                    {{ number_format($totalKgTerkumpul, 1) }} kg &bull; {{ $totalWarga }} Warga
                                </span>
                            </div>
                        </div>

                        <!-- Banner Mini Kategori Terpilah -->
                        <div class="bg-eco-cream/10 backdrop-blur-sm border border-white/10 rounded-2xl px-4 py-3 flex items-center justify-between gap-2 text-xs">
                            <span class="text-eco-cream/85 font-semibold">Kategori Diterima:</span>
                            <div class="flex items-center gap-2 font-bold text-white">
                                <span class="px-2 py-1 rounded-lg bg-white/10">🧴 Plastik</span>
                                <span class="px-2 py-1 rounded-lg bg-white/10">📦 Kertas</span>
                                <span class="px-2 py-1 rounded-lg bg-white/10">🥫 Logam</span>
                                <span class="px-2 py-1 rounded-lg bg-white/10">🍾 Kaca</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>

        <!-- MASKOT BENO MENGINTIP (POSISI DINAIKKAN PAS DI PERBATASAN & TIMBUL SAAT DI-HOVER) -->
        <div class="relative z-40 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex justify-end pointer-events-none">
            <a href="#tentang"
               class="group pointer-events-auto relative flex flex-col items-center cursor-pointer select-none mr-4 sm:mr-10 -mb-0 sm:-mb-2"
               title="Klik untuk kenalan dengan Beno!">

                <!-- Gelembung Sapaan (Timbul saat di-Hover) -->
                <div class="mb-1 px-4 py-2 rounded-2xl bg-eco-cream text-eco-dark text-xs font-extrabold shadow-xl border-2 border-eco-sage
                            opacity-0 translate-y-3 scale-75 group-hover:opacity-100 group-hover:-translate-y-1 group-hover:scale-100
                            transition-all duration-300 ease-out whitespace-nowrap">
                    👋 Hai! Yuk kenalan sama aku!
                </div>

                <!-- Gambar Maskot Beno -->
                <img src="{{ asset('images/beno maskot ngintip.png') }}"
                     onerror="this.src='{{ asset('images/beno maskot ngintip.png') }}'"
                     alt="Maskot Beno Mengintip"
                     class="w-32 sm:w-40 h-auto object-contain
                            group-hover:-translate-y-3 group-hover:scale-110 group-hover:-rotate-2
                            drop-shadow-[0_6px_10px_rgba(0,0,0,0.22)]
                            group-hover:drop-shadow-[0_20px_25px_rgba(0,0,0,0.45)]
                            transition-all duration-300 ease-out">
            </a>
        </div>
    </div>

    <!-- BAGIAN 2: PENJELASAN APA ITU ECO-RECYCLE? + KALKULATOR SIMULASI EMISI KARBON -->
    <section id="tentang" class="py-14 sm:py-20 scroll-mt-20">
        <div class="eco-section-bg" aria-hidden="true">
            <!-- Bulat-bulat bokeh hijau, sage & krem menyebar penuh -->
            <div class="eco-section-float" style="left: 4%;  width: 95px;  height: 95px;  background: rgba(139,184,130,0.45); filter: blur(6px); animation-duration: 28s; animation-delay: -2s;"></div>
            <div class="eco-section-float" style="left: 18%; width: 65px;  height: 65px;  background: rgba(217,197,137,0.55); filter: blur(4px); animation-duration: 34s; animation-delay: -14s;"></div>
            <div class="eco-section-float" style="left: 32%; width: 110px; height: 110px; background: rgba(46,83,57,0.18);   filter: blur(8px); animation-duration: 38s; animation-delay: -8s;"></div>
            <div class="eco-section-float" style="left: 46%; width: 75px;  height: 75px;  background: rgba(139,184,130,0.40); filter: blur(5px); animation-duration: 30s; animation-delay: -20s;"></div>
            <div class="eco-section-float" style="left: 60%; width: 120px; height: 120px; background: rgba(217,197,137,0.50); filter: blur(8px); animation-duration: 40s; animation-delay: -5s;"></div>
            <div class="eco-section-float" style="left: 74%; width: 70px;  height: 70px;  background: rgba(46,83,57,0.20);   filter: blur(5px); animation-duration: 32s; animation-delay: -18s;"></div>
            <div class="eco-section-float" style="left: 86%; width: 90px;  height: 90px;  background: rgba(139,184,130,0.45); filter: blur(6px); animation-duration: 27s; animation-delay: -11s;"></div>
            <div class="eco-section-float" style="left: 94%; width: 60px;  height: 60px;  background: rgba(217,197,137,0.50); filter: blur(4px); animation-duration: 36s; animation-delay: -24s;"></div>

            <!-- Emoji daur ulang (Pinggir Kiri) -->
            <span class="eco-section-float" style="left: 3%;  font-size: 26px; animation-duration: 26s; animation-delay: -3s;">♻️</span>
            <span class="eco-section-float" style="left: 10%; font-size: 22px; animation-duration: 32s; animation-delay: -16s;">🍃</span>
            <span class="eco-section-float" style="left: 17%; font-size: 25px; animation-duration: 29s; animation-delay: -9s;">🌱</span>

            <!-- Emoji daur ulang (Tengah-tengah) -->
            <span class="eco-section-float" style="left: 27%; font-size: 24px; animation-duration: 35s; animation-delay: -21s;">🌿</span>
            <span class="eco-section-float" style="left: 38%; font-size: 27px; animation-duration: 28s; animation-delay: -6s;">📦</span>
            <span class="eco-section-float" style="left: 48%; font-size: 24px; animation-duration: 39s; animation-delay: -15s;">♻️</span>
            <span class="eco-section-float" style="left: 58%; font-size: 26px; animation-duration: 31s; animation-delay: -25s;">🥤</span>
            <span class="eco-section-float" style="left: 69%; font-size: 24px; animation-duration: 33s; animation-delay: -10s;">🍃</span>

            <!-- Emoji daur ulang (Pinggir Kanan) -->
            <span class="eco-section-float" style="left: 79%; font-size: 27px; animation-duration: 27s; animation-delay: -19s;">🌍</span>
            <span class="eco-section-float" style="left: 88%; font-size: 23px; animation-duration: 34s; animation-delay: -4s;">🌱</span>
            <span class="eco-section-float" style="left: 95%; font-size: 25px; animation-duration: 30s; animation-delay: -13s;">♻️</span>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] p-7 sm:p-10 lg:p-12 border border-eco-sage/35 shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">

                    <!-- KOLOM KIRI (5 Kolom): Penjelasan Lengkap + 3 Kartu Berjejer ke Samping -->
                    <div class="lg:col-span-5 flex flex-col justify-between space-y-6">
                        <div class="space-y-4">
                            <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-800 block">
                                Tentang Platform Kami
                            </span>
                            <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-eco-dark leading-tight">
                                Apa itu Eco-Recycle Surabaya?
                            </h2>
                            <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                                <strong>Eco-Recycle</strong> adalah platform digital pengelolaan sampah berbasis <strong>3R (Reduce, Reuse, Recycle)</strong> yang menghubungkan warga Kota Surabaya dengan armada penjemputan terjadwal, pos pemilahan di Surabaya Barat, serta jaringan kafe mitra ramah lingkungan.
                            </p>
                            <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                                Setiap kilogram sampah yang tidak tercampur di <strong>TPA Benowo</strong> membantu menekan pelepasan gas metana dan emisi karbon (<strong>CO₂e</strong>) dari proses pembusukan serta pembakaran limbah. Melalui kalkulator di samping, kamu bisa melihat langsung seberapa besar kontribusimu menyelamatkan bumi!
                            </p>
                        </div>

                        <!-- 3 Pilar Nilai Utama Berjejer ke Samping -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-2">
                            <div class="p-3.5 rounded-2xl bg-eco-cream/75 border border-eco-sage/30 flex flex-col justify-between">
                                <div>
                                    <span class="text-lg block mb-1.5">🎯</span>
                                    <h4 class="font-heading font-bold text-xs text-eco-dark leading-snug">Terpilah dari Rumah</h4>
                                </div>
                                <p class="text-[11px] text-gray-600 mt-1.5 leading-relaxed">
                                    Sampah dipisah sejak di sumber agar bersih & bernilai daur ulang tinggi.
                                </p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-eco-cream/75 border border-eco-sage/30 flex flex-col justify-between">
                                <div>
                                    <span class="text-lg block mb-1.5">🚛</span>
                                    <h4 class="font-heading font-bold text-xs text-eco-dark leading-snug">Rute Terintegrasi</h4>
                                </div>
                                <p class="text-[11px] text-gray-600 mt-1.5 leading-relaxed">
                                    Pickup kurir & Eco-Hub terhubung langsung ke jalur TPA Benowo.
                                </p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-eco-cream/75 border border-eco-sage/30 flex flex-col justify-between">
                                <div>
                                    <span class="text-lg block mb-1.5">🌍</span>
                                    <h4 class="font-heading font-bold text-xs text-eco-dark leading-snug">Niat Baik & Poin</h4>
                                </div>
                                <p class="text-[11px] text-gray-600 mt-1.5 leading-relaxed">
                                    Kurangi jejak karbon sekaligus kumpulkan poin voucher kafe mitra.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- KOLOM KANAN (7 Kolom): Kalkulator Simulasi Pengurangan Emisi Karbon -->
                    <div class="lg:col-span-7 bg-eco-cream/55 rounded-3xl p-6 sm:p-8 border border-eco-sage/40 flex flex-col justify-between">
                        <div class="flex flex-wrap items-start justify-between gap-3 pb-5 border-b border-eco-sage/30">
                            <div>
                                <span class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-800 block">
                                    Simulasi Real-Time Dampak Bumi
                                </span>
                                <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-eco-dark mt-0.5">
                                    Kalkulator Pengurangan Emisi Karbon
                                </h3>
                            </div>
                            <button type="button" id="resetCarbonCalc"
                                    class="text-xs font-bold text-emerald-800 hover:text-eco-dark underline underline-offset-4 transition cursor-pointer">
                                Atur Ulang Berat
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 pt-6 items-start">

                            <!-- Kiri Kalkulator: 4 Slider Jenis Sampah -->
                            <div class="md:col-span-7 space-y-5">
                                <!-- 1. Plastik PET -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-eco-dark">🧴 Plastik PET <span class="font-normal text-gray-500">(~2.5 kg CO₂e / kg)</span></span>
                                        <div class="flex items-center gap-1.5">
                                            <span id="valPlastik" class="px-2.5 py-0.5 rounded-lg bg-white border border-eco-sage/40 font-extrabold text-eco-dark min-w-[46px] text-center">5.0</span>
                                            <span class="text-gray-500 font-semibold">kg</span>
                                        </div>
                                    </div>
                                    <input type="range" id="rangePlastik" min="0" max="25" step="0.5" value="5.0"
                                           class="w-full h-2 bg-eco-sage/35 rounded-lg appearance-none cursor-pointer accent-eco-dark">
                                </div>

                                <!-- 2. Kardus & Kertas -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-eco-dark">📦 Kardus & Kertas <span class="font-normal text-gray-500">(~1.3 kg CO₂e / kg)</span></span>
                                        <div class="flex items-center gap-1.5">
                                            <span id="valKertas" class="px-2.5 py-0.5 rounded-lg bg-white border border-eco-sage/40 font-extrabold text-eco-dark min-w-[46px] text-center">3.0</span>
                                            <span class="text-gray-500 font-semibold">kg</span>
                                        </div>
                                    </div>
                                    <input type="range" id="rangeKertas" min="0" max="25" step="0.5" value="3.0"
                                           class="w-full h-2 bg-eco-sage/35 rounded-lg appearance-none cursor-pointer accent-eco-dark">
                                </div>

                                <!-- 3. Kaleng & Logam -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-eco-dark">🥫 Kaleng & Logam <span class="font-normal text-gray-500">(~8.0 kg CO₂e / kg)</span></span>
                                        <div class="flex items-center gap-1.5">
                                            <span id="valLogam" class="px-2.5 py-0.5 rounded-lg bg-white border border-eco-sage/40 font-extrabold text-eco-dark min-w-[46px] text-center">2.0</span>
                                            <span class="text-gray-500 font-semibold">kg</span>
                                        </div>
                                    </div>
                                    <input type="range" id="rangeLogam" min="0" max="25" step="0.5" value="2.0"
                                           class="w-full h-2 bg-eco-sage/35 rounded-lg appearance-none cursor-pointer accent-eco-dark">
                                </div>

                                <!-- 4. Botol Kaca -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-eco-dark">🍾 Botol Kaca <span class="font-normal text-gray-500">(~0.8 kg CO₂e / kg)</span></span>
                                        <div class="flex items-center gap-1.5">
                                            <span id="valKaca" class="px-2.5 py-0.5 rounded-lg bg-white border border-eco-sage/40 font-extrabold text-eco-dark min-w-[46px] text-center">1.5</span>
                                            <span class="text-gray-500 font-semibold">kg</span>
                                        </div>
                                    </div>
                                    <input type="range" id="rangeKaca" min="0" max="25" step="0.5" value="1.5"
                                           class="w-full h-2 bg-eco-sage/35 rounded-lg appearance-none cursor-pointer accent-eco-dark">
                                </div>

                                <div class="pt-2 flex items-center justify-between text-[11px] text-gray-500 border-t border-eco-sage/30">
                                    <span>Syarat penjemputan kurir gratis: min. 7.0 kg</span>
                                    <span id="statusSyaratPickup" class="font-bold text-emerald-800">✓ Memenuhi syarat pickup</span>
                                </div>
                            </div>

                            <!-- Kanan Kalkulator: Hasil Emisi Karbon & Ekuivalensi Dampak Bumi -->
                            <div class="md:col-span-5 space-y-3.5">
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div class="bg-white p-3 rounded-2xl border border-eco-sage/35 shadow-xs">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Total Sampah</span>
                                        <span id="totalBeratText" class="font-heading font-extrabold text-lg text-eco-dark mt-0.5 block whitespace-nowrap">11.5 kg</span>
                                    </div>
                                    <div class="bg-emerald-50/90 p-3 rounded-2xl border border-emerald-200 shadow-xs">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Emisi Berkurang</span>
                                        <span id="totalKarbonText" class="font-heading font-extrabold text-lg text-emerald-900 mt-0.5 block whitespace-nowrap">33.6 kg</span>
                                        <span class="text-[10px] font-semibold text-emerald-700">CO₂e dicegah</span>
                                    </div>
                                </div>

                                <div class="bg-white rounded-2xl p-4 border border-eco-sage/35 space-y-2.5">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-gray-400 block">
                                        Setara Dampak Nyata bagi Bumi
                                    </span>

                                    <div class="flex items-center justify-between gap-2 text-xs py-1.5 border-b border-gray-100">
                                        <span class="text-gray-600 leading-tight">🌳 Serapan Pohon Dewasa</span>
                                        <span id="impactPohon" style="width: 92px; min-height: 40px;" class="shrink-0 flex items-center justify-center text-center px-2 py-1 rounded-md bg-eco-cream font-bold text-eco-dark leading-tight">~1.6 pohon/thn</span>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 text-xs py-1.5 border-b border-gray-100">
                                        <span class="text-gray-600 leading-tight">🛵 Hemat Emisi Motor</span>
                                        <span id="impactMotor" style="width: 92px; min-height: 40px;" class="shrink-0 flex items-center justify-center text-center px-2 py-1 rounded-md bg-eco-cream font-bold text-eco-dark leading-tight">~336 km</span>
                                    </div>

                                    <div class="flex items-center justify-between gap-2 text-xs py-1.5">
                                        <span class="text-gray-600 leading-tight">✨ Bonus Poin Warga</span>
                                        <span id="impactPoin" style="width: 92px; min-height: 40px;" class="shrink-0 flex items-center justify-center text-center px-2 py-1 rounded-md bg-emerald-100 font-extrabold text-emerald-900 leading-tight">5.600 Poin</span>
                                    </div>
                                </div>

                                <a href="{{ auth()->check() ? route('pickups.create') : route('register') }}"
                                   class="w-full py-3 px-4 rounded-2xl bg-eco-dark hover:bg-emerald-900 text-eco-cream font-bold text-xs text-center block transition shadow-sm">
                                    🌱 Wujudkan Niat Baik Ini Sekarang &rarr;
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Script Kalkulator Emisi Karbon Real-Time -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sliders = {
                plastik: document.getElementById('rangePlastik'),
                kertas: document.getElementById('rangeKertas'),
                logam: document.getElementById('rangeLogam'),
                kaca: document.getElementById('rangeKaca'),
            };

            const labels = {
                plastik: document.getElementById('valPlastik'),
                kertas: document.getElementById('valKertas'),
                logam: document.getElementById('valLogam'),
                kaca: document.getElementById('valKaca'),
            };

            const totalBeratEl = document.getElementById('totalBeratText');
            const totalKarbonEl = document.getElementById('totalKarbonText');
            const impactPohonEl = document.getElementById('impactPohon');
            const impactMotorEl = document.getElementById('impactMotor');
            const impactPoinEl = document.getElementById('impactPoin');
            const statusSyaratEl = document.getElementById('statusSyaratPickup');
            const resetBtn = document.getElementById('resetCarbonCalc');

            // Faktor pengurangan emisi karbon (kg CO2e per kg daur ulang) & poin per kg
            const factors = {
                plastik: { co2: 2.5, pts: 500 },
                kertas:  { co2: 1.3, pts: 300 },
                logam:   { co2: 8.0, pts: 800 },
                kaca:    { co2: 0.8, pts: 400 },
            };

            function updateCarbonCalculator() {
                const wPlastik = parseFloat(sliders.plastik.value) || 0;
                const wKertas  = parseFloat(sliders.kertas.value) || 0;
                const wLogam   = parseFloat(sliders.logam.value) || 0;
                const wKaca    = parseFloat(sliders.kaca.value) || 0;

                labels.plastik.textContent = wPlastik.toFixed(1);
                labels.kertas.textContent  = wKertas.toFixed(1);
                labels.logam.textContent   = wLogam.toFixed(1);
                labels.kaca.textContent    = wKaca.toFixed(1);

                const totalBerat = wPlastik + wKertas + wLogam + wKaca;
                const totalCO2 = (wPlastik * factors.plastik.co2)
                               + (wKertas  * factors.kertas.co2)
                               + (wLogam   * factors.logam.co2)
                               + (wKaca    * factors.kaca.co2);
                const totalPoin = Math.round(
                    (wPlastik * factors.plastik.pts)
                  + (wKertas  * factors.kertas.pts)
                  + (wLogam   * factors.logam.pts)
                  + (wKaca    * factors.kaca.pts)
                );

                // Ekuivalensi lingkungan: 1 pohon dewasa menyerap ~21 kg CO2/tahun; motor rata-rata ~0.1 kg CO2/km
                const pohonSetara = (totalCO2 / 21).toFixed(1);
                const motorKm = Math.round(totalCO2 * 10);

                totalBeratEl.textContent = totalBerat.toFixed(1) + ' kg';
                totalKarbonEl.textContent = totalCO2.toFixed(1) + ' kg';
                impactPohonEl.textContent = '~' + pohonSetara + ' pohon/thn';
                impactMotorEl.textContent = '~' + motorKm.toLocaleString('id-ID') + ' km';
                impactPoinEl.textContent  = totalPoin.toLocaleString('id-ID') + ' Poin';

                if (totalBerat >= 7.0) {
                    statusSyaratEl.textContent = '✓ Memenuhi syarat pickup';
                    statusSyaratEl.className = 'font-bold text-emerald-800';
                } else {
                    statusSyaratEl.textContent = 'Min. 7.0 kg untuk pickup (Drop-off bebas)';
                    statusSyaratEl.className = 'font-semibold text-amber-700';
                }
            }

            Object.values(sliders).forEach(slider => {
                slider.addEventListener('input', updateCarbonCalculator);
            });

            resetBtn.addEventListener('click', function () {
                sliders.plastik.value = 5.0;
                sliders.kertas.value  = 3.0;
                sliders.logam.value   = 2.0;
                sliders.kaca.value    = 1.5;
                updateCarbonCalculator();
            });

            updateCarbonCalculator();
        });
    </script>

    <!-- BAGIAN 3: PILAR PROGRAM 3R -->
    <section id="program" class="py-14 bg-white border-y border-eco-sage/25 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative z-10 text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-800">Ekosistem Sirkular</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-eco-dark mt-2">
                    3 Aksi Nyata untuk Surabaya Lebih Bersih
                </h2>
                <p class="text-sm text-gray-600 mt-3">
                    Kombinasi fitur jemput sampah, promo tumbler kafe mitra, serta kebiasaan sederhana yang bisa langsung kamu terapkan dari rumah.
                </p>
            </div>

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-7">
                <!-- 01. Recycle (Fitur Utama) -->
                <div class="p-7 rounded-3xl bg-eco-cream/50 border border-eco-sage/40 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-eco-dark text-white flex items-center justify-center text-2xl mb-5 shadow-sm">
                            ♻️
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">01. Recycle</span>
                        <h3 class="font-heading font-bold text-xl text-eco-dark mt-1 mb-3">Pickup & Drop-off Terjadwal</h3>
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">
                            Pilih metode penyetoran sesuai volume sampahmu dengan transparansi penimbangan langsung oleh mitra kurir:
                        </p>
                        <ul class="space-y-2 text-xs text-eco-dark font-medium">
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span><strong>Pickup Rumah:</strong> 7 – 20 kg (Sesi Pagi & Sore)</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span><strong>Drop-off Eco-Hub:</strong> 0.1 – 100 kg (Surabaya Barat)</span>
                            </li>
                        </ul>
                    </div>
                </div>


                <!-- 02. Reduce (Fitur Eco-Cup) -->
                <div class="p-7 rounded-3xl bg-eco-cream/50 border border-eco-sage/40 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-eco-dark text-white flex items-center justify-center text-2xl mb-5 shadow-sm">
                            ☕
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">02. Reduce</span>
                        <h3 class="font-heading font-bold text-xl text-eco-dark mt-1 mb-3">Eco-Cup & Voucher Kafe</h3>
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">
                            Kurangi gelas plastik sekali pakai dengan membawa tumbler sendiri saat nongkrong di kafe mitra Surabaya:
                        </p>
                        <ul class="space-y-2 text-xs text-eco-dark font-medium">
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span><strong>Bronze Tier:</strong> Tukar voucher diskon minuman mitra</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span><strong>Silver Tier (5.000+ Pts):</strong> Akses voucher spesial</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- 03. Reuse (Saran & Kebiasaan Harian) -->
                <div class="p-7 rounded-3xl bg-eco-cream/50 border border-eco-sage/40 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-eco-dark text-white flex items-center justify-center text-2xl mb-5 shadow-sm">
                            🛍️
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">03. Reuse</span>
                        <h3 class="font-heading font-bold text-xl text-eco-dark mt-1 mb-3">Gunakan Ulang Kemasanmu</h3>
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">
                            Sebelum dibuang atau disetor, cek barang di rumah yang masih layak dipakai berulang kali untuk menekan timbulan sampah:
                        </p>
                        <ul class="space-y-2 text-xs text-eco-dark font-medium">
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span><strong>Paperbag & Kardus:</strong> Pakai ulang untuk belanja atau kirim paket</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span><strong>Toples & Botol Kaca:</strong> Alih fungsi jadi wadah bumbu atau tanaman</span>
                            </li>
                        </ul>
                    </div>
                </div>

                
            </div>
        </div>
    </section>

    <!-- BAGIAN 4: TARIF POIN & CARA KERJA -->
    <section id="tarif-poin" class="py-16 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

            <div>
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-800">Transparansi Nilai Tukar</span>
                        <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-eco-dark mt-1">
                            Estimasi Poin per Kilogram Sampah
                        </h2>
                    </div>
                    <p class="text-xs sm:text-sm text-gray-600 max-w-md">
                        Pastikan sampah dalam kondisi kering, bersih, dan terpilah sesuai kategori agar mendapat poin penuh saat ditimbang kurir.
                    </p>
                </div>

                <!-- Keempat kartu dibuat seragam: border-transparent di awal, lalu muncul border hijau (hover:border-eco-sage / hover:ring-2) saat di-hover -->
                <div class="relative z-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <!-- Plastik -->
                    <div class="group bg-white p-6 rounded-3xl border-2 border-transparent hover:border-eco-sage hover:-translate-y-1 hover:shadow-md transition-all duration-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-3xl group-hover:scale-110 transition-transform duration-200">🧴</span>
                            <span class="px-3 py-1 rounded-full bg-eco-cream group-hover:bg-eco-dark text-eco-dark group-hover:text-eco-cream font-extrabold text-xs transition-colors">500 Pts / kg</span>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">Plastik</h3>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">Botol air mineral PET, gelas plastik bening, jerigen, dan kemasan plastik bersih.</p>
                    </div>

                    <!-- Kertas & Kardus -->
                    <div class="relative z-10 group bg-white p-6 rounded-3xl border-2 border-transparent hover:border-eco-sage hover:-translate-y-1 hover:shadow-md transition-all duration-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-3xl group-hover:scale-110 transition-transform duration-200">📦</span>
                            <span class="px-3 py-1 rounded-full bg-eco-cream group-hover:bg-eco-dark text-eco-dark group-hover:text-eco-cream font-extrabold text-xs transition-colors">300 Pts / kg</span>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">Kertas & Kardus</h3>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">Kardus paket (dilipat rapi), kertas HVS bekas, koran, majalah, dan buku tulis kering.</p>
                    </div>

                    <!-- Logam & Kaleng (Sudah dihapus ring-2 permanennya & disamakan dengan kartu lainnya) -->
                    <div class="relative z-10 group bg-white p-6 rounded-3xl border-2 border-transparent hover:border-eco-sage hover:-translate-y-1 hover:shadow-md transition-all duration-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-3xl group-hover:scale-110 transition-transform duration-200">🥫</span>
                            <span class="px-3 py-1 rounded-full bg-eco-cream group-hover:bg-eco-dark text-eco-dark group-hover:text-eco-cream font-extrabold text-xs transition-colors">800 Pts / kg</span>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">Logam & Kaleng</h3>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">Kaleng minuman aluminium, kaleng susu/biskuit, dan logam ringan non-berbahaya.</p>
                    </div>

                    <!-- Kaca / Botol -->
                    <div class="relative z-10 group bg-white p-6 rounded-3xl border-2 border-transparent hover:border-eco-sage hover:-translate-y-1 hover:shadow-md transition-all duration-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-3xl group-hover:scale-110 transition-transform duration-200">🍾</span>
                            <span class="px-3 py-1 rounded-full bg-eco-cream group-hover:bg-eco-dark text-eco-dark group-hover:text-eco-cream font-extrabold text-xs transition-colors">400 Pts / kg</span>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">Kaca / Botol</h3>
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">Botol sirup, botol kecap/saus kaca utuh (tidak pecah) yang sudah dibilas bersih.</p>
                    </div>
                </div>
            </div>

            <!-- Cara Kerja 3 Langkah (Nomor 1, 2, dan 3 seragam hijau tua) -->
            <div id="cara-kerja" class="relative z-10 bg-white p-8 sm:p-10 rounded-[2rem] border border-eco-sage/30 shadow-sm">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-800">Mudah & Terpantau</span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-eco-dark mt-1">
                        3 Langkah Setor Sampah di Eco-Recycle
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="relative space-y-3">
                        <div class="w-10 h-10 rounded-full bg-eco-dark text-eco-cream font-heading font-extrabold flex items-center justify-center text-sm">
                            1
                        </div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">Pilah & Ajukan di Aplikasi</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Masukkan perkiraan berat tiap jenis sampah dan tandai titik rumahmu di peta Surabaya (minimal 7 kg untuk Pickup, atau bebas minimal via Drop-off).
                        </p>
                    </div>

                    <div class="relative space-y-3">
                        <div class="w-10 h-10 rounded-full bg-eco-dark text-eco-cream font-heading font-extrabold flex items-center justify-center text-sm">
                            2
                        </div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">Penimbangan oleh Mitra Kurir</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Kurir zona Surabaya datang sesuai sesi pilihanmu (Pagi/Sore) untuk menimbang berat aktual dan membawa sampah ke jalur terpadu TPA Benowo.
                        </p>
                    </div>

                    <div class="relative space-y-3">
                        <div class="w-10 h-10 rounded-full bg-eco-dark text-eco-cream font-heading font-extrabold flex items-center justify-center text-sm">
                            3
                        </div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">Klaim Poin & Naik Peringkat</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Saldo poin otomatis masuk ke akunmu, posisimu naik di <strong>Leaderboard Warga Surabaya</strong>, dan poin siap ditukar voucher kafe mitra!
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- BAGIAN 5: CUPLIKAN LEADERBOARD WARGA -->
    <section id="leaderboard" class="relative z-10 pb-16 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-eco-dark text-white rounded-[2rem] p-8 sm:p-10 shadow-lg border border-eco-sage/20">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-extrabold uppercase tracking-widest text-eco-sage">🏆 Apresiasi Kontribusi Warga</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-eco-cream text-[11px] font-semibold">
                                {{ now()->locale('id')->translatedFormat('F Y') }}
                            </span>
                        </div>
                        <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-white mt-1.5">
                            Top 3 Pahlawan Lingkungan Surabaya
                        </h2>
                    </div>
                    <a href="{{ auth()->check() ? url('/dashboard') : route('register') }}" class="self-start md:self-auto px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-eco-cream font-bold text-xs sm:text-sm border border-white/15 transition">
                        {{ auth()->check() ? 'Lihat Peringkat Lengkap di Dashboard →' : 'Gabung & Kejar Peringkat →' }}
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @forelse($topLeaders as $idx => $leader)
                        <div class="p-5 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <span class="text-2xl shrink-0">
                                    @if($idx === 0) 🥇 @elseif($idx === 1) 🥈 @else 🥉 @endif
                                </span>
                                <div class="min-w-0">
                                    <p class="font-heading font-bold text-base text-white truncate">{{ $leader->name }}</p>
                                    <span class="text-xs text-eco-sage">
                                        {{ ($leader->total_points ?? 0) >= 5000 ? '⭐ Silver Tier' : '🥉 Bronze Tier' }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-heading font-extrabold text-lg text-white block">{{ number_format($leader->display_points ?? 0) }}</span>
                                <span class="text-[11px] text-eco-cream/70">Pts</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 p-6 rounded-2xl bg-white/5 border border-white/10 text-center text-sm text-eco-cream/80">
                            Jadilah warga Surabaya pertama yang memuncaki klasemen poin bulan ini!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- BAGIAN KEMITRAAN KAFE & BENEFIT (REQUEST JOIN) -->
    <section id="mitra-kafe" class="relative py-20 overflow-hidden scroll-mt-20">
        <!-- Foto Background Kafe -->
        <img src="{{ asset('images/bg-kafe.jpg') }}"
            alt="Suasana Kafe Mitra Eco-Recycle"
            class="absolute inset-0 w-full h-full object-cover object-center"
            onerror="this.style.display='none';">

        <!-- Lapisan Overlay Hijau Tua Transparan (Senada dengan Hero Section) -->
        <div class="absolute inset-0 bg-[#1B3A26]/85 backdrop-blur-[2px]"></div>

        <!-- Konten Utama -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-[11px] font-extrabold uppercase tracking-widest text-eco-sage">
                    Kemitraan Eco-Cup
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-white mt-3">
                    Bergabung Bersama Jaringan Kafe Mitra Surabaya
                </h2>
                <p class="text-sm text-eco-cream/85 mt-3">
                    Perluas jangkauan pelanggan peduli lingkungan dan dukung pengurangan gelas plastik sekali pakai bersama kami.
                </p>
            </div>

            <!-- Daftar Logo Kafe Mitra (Bulat) -->
            <div class="flex flex-wrap justify-center items-start gap-6 sm:gap-8 mb-12">
                @php
                    $cafes = [
                        ['name' => 'Fore Coffee', 'img' => 'logo-fore.png', 'init' => 'FC'],
                        ['name' => 'Titik Koma', 'img' => 'logo-titik-koma-cafe.png', 'init' => 'TK'],
                        ['name' => 'Kopi Kenangan', 'img' => 'logo-kopken.png', 'init' => 'KK'],
                        ['name' => 'Tomoro Coffee', 'img' => 'logo-tomoro.png', 'init' => 'TC'],
                        ['name' => 'Janji Jiwa', 'img' => 'logo-janji-jiwa.png', 'init' => 'JJ'],
                        ['name' => 'Point Coffee', 'img' => 'logo-point-coffee.png', 'init' => 'PC'],
                    ];
                @endphp
                @foreach ($cafes as $cafe)
                    <div class="flex flex-col items-center gap-2 w-20 text-center group">
                        <div class="w-16 h-16 rounded-full bg-white p-1 border-2 border-white/30 shadow-md overflow-hidden flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                            <img src="{{ asset('images/cafes/' . $cafe['img']) }}" alt="{{ $cafe['name'] }}" class="w-full h-full object-cover rounded-full" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <span class="hidden w-full h-full items-center justify-center rounded-full bg-emerald-100 text-eco-dark font-extrabold text-sm">{{ $cafe['init'] }}</span>
                        </div>
                        <span class="text-xs font-semibold text-white/95 leading-tight">{{ $cafe['name'] }}</span>
                    </div>
                @endforeach
            </div>

            <!-- 4 Kartu Benefit (Glassmorphism agar menyatu dengan background foto kafe) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/15 p-5 text-white hover:bg-white/15 transition">
                    <span class="text-xl block mb-2">📈</span>
                    <h3 class="font-heading font-bold text-base text-white mb-1">Pelanggan Baru Loyal</h3>
                    <p class="text-xs text-eco-cream/85 leading-relaxed">Warga yang punya poin akan menukarkannya di kafe Anda dan berpeluang menjadi langganan.</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/15 p-5 text-white hover:bg-white/15 transition">
                    <span class="text-xl block mb-2">📣</span>
                    <h3 class="font-heading font-bold text-base text-white mb-1">Promosi Gratis</h3>
                    <p class="text-xs text-eco-cream/85 leading-relaxed">Logo kafe tampil di beranda utama dan katalog voucher Eco-Recycle Surabaya.</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/15 p-5 text-white hover:bg-white/15 transition">
                    <span class="text-xl block mb-2">🥤</span>
                    <h3 class="font-heading font-bold text-base text-white mb-1">Hemat Biaya Cup</h3>
                    <p class="text-xs text-eco-cream/85 leading-relaxed">Promo Eco-Cup berlaku untuk pelanggan yang membawa tumbler sendiri (BYOT).</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/15 p-5 text-white hover:bg-white/15 transition">
                    <span class="text-xl block mb-2">📱</span>
                    <h3 class="font-heading font-bold text-base text-white mb-1">Validasi QR Praktis</h3>
                    <p class="text-xs text-eco-cream/85 leading-relaxed">Dapatkan akun khusus mitra kafe untuk validasi kode voucher secara cepat dan terdata.</p>
                </div>
            </div>

            <!-- Tombol Menuju Form -->
            <div class="text-center">
                <a href="{{ route('cafe-join.create') }}"
                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl bg-eco-sage hover:bg-emerald-400 text-eco-dark font-extrabold text-sm sm:text-base transition shadow-md">
                    Ajukan Kerja Sama Kafe &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER RESMI ECO-RECYCLE SURABAYA -->
    <footer class="bg-[#1B3A26] text-eco-cream border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

                <!-- Kolom 1: Brand & Deskripsi -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-white p-0.5 overflow-hidden flex items-center justify-center shrink-0">
                            <img src="{{ asset('images/logo baru.png') }}"
                                alt="Logo Eco-Recycle Surabaya"
                                class="w-full h-full object-cover rounded-full">
                        </div>
                        <div>
                            <span class="font-heading font-extrabold text-lg tracking-wide text-white block leading-none">
                                ECO-RECYCLE
                            </span>
                            <span class="text-[10px] tracking-widest uppercase text-eco-sage font-semibold">
                                Surabaya
                            </span>
                        </div>
                    </div>
                    <p class="text-xs text-eco-cream/80 leading-relaxed">
                        Platform pemilahan sampah warga Surabaya Barat yang terintegrasi menuju <strong>TPA Benowo</strong>. Ubah sampah terpilah jadi poin dan tukarkan di kafe mitra Eco-Cup.
                    </p>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div>
                    <h3 class="font-heading font-bold text-sm text-white uppercase tracking-wider mb-4">
                        Navigasi
                    </h3>
                    <ul class="space-y-2.5 text-xs text-eco-cream/80">
                        <li><a href="#tentang" class="hover:text-eco-sage transition">Apa itu Eco-Recycle?</a></li>
                        <li><a href="#program" class="hover:text-eco-sage transition">Program 3R</a></li>
                        <li><a href="#mitra-kafe" class="hover:text-eco-sage transition">Mitra Kafe Eco-Cup</a></li>
                        <li><a href="{{ route('cafe-join.create') }}" class="hover:text-eco-sage transition">Ajukan Kerja Sama Kafe</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Lokasi & Jam Operasional -->
                <div>
                    <h3 class="font-heading font-bold text-sm text-white uppercase tracking-wider mb-4">
                        Titik Drop-off
                    </h3>
                    <ul class="space-y-2.5 text-xs text-eco-cream/80 leading-relaxed">
                        <li>
                            <strong class="text-white block">Eco-Hub Surabaya Barat</strong>
                            Jl. Raya Lontar No. 128, Kec. Sambikerep, Surabaya
                        </li>
                        <li>
                            <strong class="text-white block">Jam Operasional</strong>
                            Senin – Minggu, 07.00 – 17.00 WIB
                        </li>
                    </ul>
                </div>

                <!-- Kolom 4: Kontak Resmi -->
                <div>
                    <h3 class="font-heading font-bold text-sm text-white uppercase tracking-wider mb-4">
                        Hubungi Kami
                    </h3>
                    <ul class="space-y-2.5 text-xs text-eco-cream/80">
                        <li>
                            <a href="https://wa.me/6281234567890" target="_blank" class="hover:text-eco-sage transition inline-flex items-center gap-2">
                                <span>📱</span> <span>+62 812-3456-7890 (WhatsApp)</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:halo@eco-recycle.id" class="hover:text-eco-sage transition inline-flex items-center gap-2">
                                <span>✉️</span> <span>halo@eco-recycle.id</span>
                            </a>
                        </li>
                        <li class="pt-2 flex items-center gap-2.5">
                            <a href="#" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-[11px] font-semibold transition">
                                Instagram
                            </a>
                            <a href="#" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-[11px] font-semibold transition">
                                TikTok
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Baris Bawah: Copyright -->
            <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-eco-cream/65">
                <p>&copy; {{ date('Y') }} Eco-Recycle Surabaya. Seluruh hak cipta dilindungi.</p>
                <p>Gerakan Pemilahan Sampah Warga Surabaya &bull; Terintegrasi TPA Benowo</p>
            </div>
        </div>
    </footer>

</body>
</html>