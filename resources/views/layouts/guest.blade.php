<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Eco-Recycle') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo baru rmv bg.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(var(--tw-rotate, 0deg)); }
            50% { transform: translateY(-10px) rotate(var(--tw-rotate, 0deg)); }
        }
        @keyframes floatFast {
            0%, 100% { transform: translateY(0px) rotate(var(--tw-rotate, 0deg)); }
            50% { transform: translateY(-6px) rotate(var(--tw-rotate, 0deg)); }
        }
        .animate-float-slow { animation: floatSlow 4.5s ease-in-out infinite; }
        .animate-float-fast { animation: floatFast 3.2s ease-in-out infinite; }
    </style>
    @include('partials.cursor')
</head>
<body class="font-sans text-gray-900 antialiased bg-[#F4EFE6] overflow-x-hidden">
    <div class="relative min-h-screen flex items-center justify-center px-4 py-10 overflow-hidden">

        <!-- =========================================================
             DEKORASI LATAR BELAKANG (RAME & LUCU, TEMA ECO-RECYCLE)
             ========================================================= -->

        <!-- 1. Watermark Teks Raksasa di Tengah Belakang -->
        <div aria-hidden="true"
             class="pointer-events-none select-none fixed inset-0 flex items-center justify-center z-0 overflow-hidden">
            <span class="text-[24vw] font-black tracking-tighter text-[#1E3F35]/[0.035] leading-none whitespace-nowrap">
                RECYCLE
            </span>
        </div>

        <!-- 2. Blob Pastel Blur (Lebih Berwarna & Lembut) -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#A3B899]/40 blur-3xl z-0"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-12 w-80 h-80 rounded-full bg-[#E5D3B3]/70 blur-3xl z-0"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-10 -right-24 w-80 h-80 rounded-full bg-[#1E3F35]/15 blur-3xl z-0"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-16 right-8 w-72 h-72 rounded-full bg-[#D7E3D4]/80 blur-2xl z-0"></div>

        <!-- 3. Lingkaran Solid Lembut (Ala From Broole) -->
        <div aria-hidden="true" class="pointer-events-none hidden md:block absolute top-[12%] left-[8%] w-16 h-16 rounded-full bg-gradient-to-br from-[#A3B899]/45 to-transparent z-0"></div>
        <div aria-hidden="true" class="pointer-events-none hidden md:block absolute top-[16%] left-[40%] w-10 h-10 rounded-full bg-gradient-to-br from-[#E2CFA8]/80 to-transparent z-0"></div>
        <div aria-hidden="true" class="pointer-events-none hidden md:block absolute bottom-[14%] left-[42%] w-20 h-20 rounded-full bg-gradient-to-tr from-[#1E3F35]/15 to-transparent z-0"></div>
        <div aria-hidden="true" class="pointer-events-none hidden md:block absolute top-[10%] right-[14%] w-14 h-14 rounded-full bg-gradient-to-bl from-[#E2CFA8]/75 to-transparent z-0"></div>

        <!-- 4. Titik-titik & Bintang Kecil (Sparkles) -->
        <div aria-hidden="true" class="pointer-events-none absolute top-[20%] left-[18%] w-2.5 h-2.5 rounded-full bg-[#1E3F35]/40 z-0"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-[35%] left-[6%] w-3 h-3 rounded-full bg-[#E5A93C]/50 z-0"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-[26%] left-[10%] w-2 h-2 rounded-full bg-emerald-700/50 z-0"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-[18%] right-[12%] w-3 h-3 rounded-full bg-[#1E3F35]/30 z-0"></div>
        <div aria-hidden="true" class="pointer-events-none hidden md:block absolute top-[26%] right-[8%] text-xl opacity-70 animate-float-fast z-0">✨</div>
        <div aria-hidden="true" class="pointer-events-none hidden md:block absolute bottom-[30%] right-[6%] text-2xl opacity-75 rotate-12 animate-float-slow z-0">🍃</div>
        <div aria-hidden="true" class="pointer-events-none hidden md:block absolute top-[12%] left-[26%] text-2xl opacity-70 -rotate-12 animate-float-fast z-0">🌱</div>

        <!-- 5. Stiker/Badge Mengambang di Pojok -->
        <div aria-hidden="true"
             class="pointer-events-none hidden lg:flex absolute top-10 left-12 -rotate-6 bg-white/90 backdrop-blur-sm border border-[#1E3F35]/10 shadow-md rounded-2xl px-4 py-2 items-center gap-2 animate-float-slow z-0">
            <span class="text-lg">🌿</span>
            <span class="text-xs font-extrabold tracking-wide text-[#1E3F35] uppercase">Go Green</span>
        </div>

        <div aria-hidden="true"
             class="pointer-events-none hidden lg:flex absolute bottom-10 left-14 rotate-3 bg-white/90 backdrop-blur-sm border border-[#1E3F35]/10 shadow-md rounded-2xl px-4 py-2 items-center gap-2 animate-float-fast z-0">
            <span class="text-lg">✨</span>
            <span class="text-xs font-bold text-[#1E3F35]">Tukar Sampah Jadi Poin</span>
        </div>

        <div aria-hidden="true"
             class="pointer-events-none hidden lg:flex absolute top-12 right-12 rotate-6 bg-[#1E3F35] text-white shadow-md rounded-2xl px-4 py-2 items-center gap-2 animate-float-slow z-0">
            <span class="text-base">♻️</span>
            <span class="text-[11px] font-bold tracking-wider uppercase">Surabaya</span>
        </div>

        <!-- =========================================================
             KONTEN UTAMA: 2 KOLOM (BENO DI KIRI, FORM DI KANAN)
             ========================================================= -->
        <div class="relative z-10 w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center">

            <!-- KIRI: Maskot Beno + Speech Bubble + Stiker Kecil -->
            <div class="hidden md:flex flex-col items-center justify-center relative">
                <!-- Speech Bubble Sapaan (Dinamis) -->
                <div class="relative self-end mr-4 mb-2 bg-white border-2 border-[#1E3F35]/15 shadow-lg rounded-3xl px-5 py-3 animate-float-fast">
                    <p class="text-sm font-extrabold text-[#1E3F35] leading-snug">
                        Halo! 👋
                    </p>
                    <p class="text-xs font-medium text-gray-600">
                        @if (request()->routeIs('register'))
                            Yuk daftar & mulai setor sampah!
                        @else
                            Yuk masuk & setor sampah!
                        @endif
                    </p>
                    <!-- Segitiga kecil penunjuk ke Beno -->
                    <div class="w-4 h-4 bg-white border-b-2 border-r-2 border-[#1E3F35]/15 rotate-45 absolute -bottom-2 left-8"></div>
                </div>

                <!-- Stiker Emoji Mengambang di Dekat Beno -->
                <div aria-hidden="true" class="absolute top-24 left-6 text-2xl -rotate-12 animate-float-slow select-none">⭐</div>
                <div aria-hidden="true" class="absolute bottom-14 right-6 text-2xl rotate-12 animate-float-fast select-none">💚</div>
                <div aria-hidden="true" class="absolute bottom-24 left-2 bg-[#E5D3B3]/90 text-[#1E3F35] text-[11px] font-black px-3 py-1 rounded-full shadow-sm -rotate-6 animate-float-slow">
                    +100 Poin / kg
                </div>

                <!-- Foto Beno -->
                <img src="{{ asset('images/beno maskot rmv bg.png') }}"
                     alt="Beno Maskot Eco-Recycle"
                     class="w-full max-w-sm object-contain drop-shadow-xl animate-float-slow relative z-10">

                <!-- Pijakan / Bayangan Lembut di Bawah Kaki Beno -->
                <div class="w-48 h-4 rounded-full bg-[#1E3F35]/15 blur-md -mt-4"></div>
            </div>

            <!-- KANAN: Kartu Form Login / Register -->
            <div class="relative w-full max-w-md mx-auto bg-white/95 backdrop-blur-md px-7 py-8 sm:px-9 sm:py-10 rounded-3xl shadow-xl shadow-[#1E3F35]/10 border border-[#1E3F35]/10">
                <!-- Pita kecil lucu di pojok kartu -->
                <div aria-hidden="true" class="hidden sm:flex items-center gap-1 bg-[#E5D3B3] text-[#1E3F35] text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm absolute -top-3 right-6 rotate-2">
                    <span>🌿</span> Eco Member
                </div>

                <!-- Logo & Heading (Dinamis) -->
                <div class="flex flex-col items-center text-center mb-6">
                    <a href="/" class="mb-3 hover:scale-105 transition">
                        <img src="{{ asset('images/logo baru rmv bg.png') }}"
                             alt="Eco-Recycle Surabaya"
                             class="w-20 h-20 object-contain">
                    </a>
                    @if (request()->routeIs('register'))
                        <h1 class="text-xl font-bold text-[#1E3F35]">Buat Akun Baru</h1>
                        <p class="text-xs text-gray-500 mt-1">Daftar Akun Eco-Recycle Anda</p>
                    @else
                        <h1 class="text-xl font-bold text-[#1E3F35]">Selamat Datang Kembali!</h1>
                        <p class="text-xs text-gray-500 mt-1">Masuk ke Akun Eco-Recycle Anda</p>
                    @endif
                </div>

                <!-- Slot Form (dari login.blade.php / register.blade.php) -->
                {{ $slot }}

                <!-- Footer Links (Dinamis) -->
                <div class="mt-6 text-center space-y-2">
                    @if (request()->routeIs('register'))
                        @if (Route::has('login'))
                            <p class="text-xs text-gray-600">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="font-bold text-[#1E3F35] hover:underline">
                                    Login Sekarang
                                </a>
                            </p>
                        @endif
                    @else
                        @if (Route::has('register'))
                            <p class="text-xs text-gray-600">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="font-bold text-[#1E3F35] hover:underline">
                                    Daftar Sekarang
                                </a>
                            </p>
                        @endif
                    @endif
                    <a href="/" class="inline-block text-xs font-semibold text-[#1E3F35]/70 hover:text-[#1E3F35] transition">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </div>

        </div>
    </div>
</body>
</html>