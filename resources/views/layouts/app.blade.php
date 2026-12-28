<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo baru rmv bg.png') }}?v=2">

        <!-- Fonts: Outfit (Heading Modern & Ramah) + DM Sans (Body Bersih) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:600,700,800|dm-sans:400,500,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Google Fonts: Lora & Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Lora:ital,wght@0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Animasi Background Eco-Recycle -->
        <!-- Animasi Background Eco-Recycle -->
        <style>
            .eco-bg-layer {
                position: fixed;
                top: 165px; /* Mulai tepat di bawah navbar + header */
                left: 0;
                right: 0;
                bottom: 0;
                overflow: hidden;
                pointer-events: none;
                z-index: 1; /* Di atas background krem, tapi di belakang kartu/teks */
            }

            .eco-float {
                position: absolute;
                top: -80px;
                border-radius: 9999px;
                animation-name: ecoFall;
                animation-timing-function: linear;
                animation-iteration-count: infinite;
            }

            @keyframes ecoFall {
                0% {
                    transform: translateY(0) rotate(0deg);
                    opacity: 0;
                }
                10% {
                    opacity: 0.65; /* Lebih jelas kelihatan */
                }
                85% {
                    opacity: 0.65;
                }
                100% {
                    transform: translateY(110vh) rotate(360deg);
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
    </head>
    <body class="font-sans antialiased bg-eco-cream">
        <!-- Background Animasi Eco-Recycle -->
        <!-- Background Animasi Eco-Recycle (Versi Rame) -->
        <div class="eco-bg-layer" aria-hidden="true">
            <!-- Bulat-bulat bokeh hijau, sage & krem (lebih banyak & bervariasi) -->
            <div class="eco-float" style="left: 3%;  width: 95px;  height: 95px;  background: rgba(139,184,130,0.45); filter: blur(6px); animation-duration: 14s; animation-delay: 0s;"></div>
            <div class="eco-float" style="left: 14%; width: 55px;  height: 55px;  background: rgba(46,83,57,0.22);   filter: blur(4px); animation-duration: 17s; animation-delay: -5s;"></div>
            <div class="eco-float" style="left: 24%; width: 80px;  height: 80px;  background: rgba(217,197,137,0.55); filter: blur(5px); animation-duration: 19s; animation-delay: -9s;"></div>
            <div class="eco-float" style="left: 36%; width: 120px; height: 120px; background: rgba(139,184,130,0.35); filter: blur(8px); animation-duration: 22s; animation-delay: -2s;"></div>
            <div class="eco-float" style="left: 49%; width: 60px;  height: 60px;  background: rgba(217,197,137,0.50); filter: blur(4px); animation-duration: 15s; animation-delay: -11s;"></div>
            <div class="eco-float" style="left: 61%; width: 105px; height: 105px; background: rgba(46,83,57,0.20);   filter: blur(7px); animation-duration: 21s; animation-delay: -4s;"></div>
            <div class="eco-float" style="left: 74%; width: 70px;  height: 70px;  background: rgba(139,184,130,0.45); filter: blur(5px); animation-duration: 16s; animation-delay: -8s;"></div>
            <div class="eco-float" style="left: 85%; width: 90px;  height: 90px;  background: rgba(217,197,137,0.50); filter: blur(6px); animation-duration: 18s; animation-delay: -1s;"></div>
            <div class="eco-float" style="left: 94%; width: 65px;  height: 65px;  background: rgba(46,83,57,0.25);   filter: blur(4px); animation-duration: 20s; animation-delay: -12s;"></div>

            <!-- Emoji daur ulang & lingkungan (14 item menyebar rata) -->
            <span class="eco-float" style="left: 5%;  font-size: 28px; animation-duration: 13s; animation-delay: -1s;">♻️</span>
            <span class="eco-float" style="left: 11%; font-size: 22px; animation-duration: 16s; animation-delay: -7s;">🍃</span>
            <span class="eco-float" style="left: 18%; font-size: 26px; animation-duration: 14s; animation-delay: -3s;">🌱</span>
            <span class="eco-float" style="left: 26%; font-size: 24px; animation-duration: 18s; animation-delay: -10s;">🥤</span>
            <span class="eco-float" style="left: 33%; font-size: 28px; animation-duration: 15s; animation-delay: -5s;">🌿</span>
            <span class="eco-float" style="left: 41%; font-size: 24px; animation-duration: 19s; animation-delay: -12s;">📦</span>
            <span class="eco-float" style="left: 47%; font-size: 22px; animation-duration: 13s; animation-delay: -2s;">♻️</span>
            <span class="eco-float" style="left: 54%; font-size: 26px; animation-duration: 17s; animation-delay: -8s;">🌍</span>
            <span class="eco-float" style="left: 62%; font-size: 24px; animation-duration: 14s; animation-delay: -4s;">🍃</span>
            <span class="eco-float" style="left: 69%; font-size: 28px; animation-duration: 18s; animation-delay: -11s;">🌱</span>
            <span class="eco-float" style="left: 76%; font-size: 23px; animation-duration: 16s; animation-delay: -6s;">🗑️</span>
            <span class="eco-float" style="left: 83%; font-size: 26px; animation-duration: 15s; animation-delay: -1s;">🌿</span>
            <span class="eco-float" style="left: 89%; font-size: 25px; animation-duration: 19s; animation-delay: -9s;">📦</span>
            <span class="eco-float" style="left: 95%; font-size: 24px; animation-duration: 14s; animation-delay: -3s;">♻️</span>
        </div>

        <div class="relative z-10 min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-eco-cream/80 backdrop-blur-xs border-b border-stone-200">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>