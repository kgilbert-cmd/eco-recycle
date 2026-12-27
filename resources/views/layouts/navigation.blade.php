<nav x-data="{ open: false }" class="sticky top-0 left-0 right-0 z-50 bg-eco-dark/95 backdrop-blur-md border-b border-white/10 shadow-md">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group shrink-0">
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
        <div class="hidden md:flex items-center gap-7 text-sm font-semibold text-eco-cream/85">
            @if (Auth::user()?->role === 'pribadi')
                <a href="{{ route('dashboard') }}#dashboard" class="hover:text-eco-sage transition">
                    Dashboard
                </a>
                <a href="{{ route('dashboard') }}#aksi" class="hover:text-eco-sage transition">
                    Aksi Ramah Lingkungan
                </a>
                <a href="{{ route('dashboard') }}#leaderboard" class="hover:text-eco-sage transition">
                    Leaderboard
                </a>

            @elseif (Auth::user()?->role === 'admin')
                <a href="{{ url('/admin/dashboard') }}"
                class="hover:text-eco-sage transition {{ request()->is('admin/dashboard') ? 'text-white underline underline-offset-8 decoration-2 decoration-eco-sage' : '' }}">
                    Dashboard
                </a>
                <a href="{{ url('/admin/pickups') }}"
                class="hover:text-eco-sage transition {{ request()->is('admin/pickups*') ? 'text-white underline underline-offset-8 decoration-2 decoration-eco-sage' : '' }}">
                    Permintaan Sampah
                </a>
                <a href="{{ url('/admin/customers') }}"
                class="hover:text-eco-sage transition {{ request()->is('admin/customers*') ? 'text-white underline underline-offset-8 decoration-2 decoration-eco-sage' : '' }}">
                    Data Customer
                </a>
                <a href="{{ url('/admin/kurir') }}"
                class="hover:text-eco-sage transition {{ request()->is('admin/kurir*') ? 'text-white underline underline-offset-8 decoration-2 decoration-eco-sage' : '' }}">
                    Data Kurir
                </a>
                <a href="{{ url('/admin/partnerships') }}"
                class="hover:text-eco-sage transition {{ request()->is('admin/partnerships*') ? 'text-white underline underline-offset-8 decoration-2 decoration-eco-sage' : '' }}">
                    Mitra Kafe
                </a>
            @endif
        </div>

        <!-- Right Side: Poin Badge & Dropdown Profil -->
        <div class="hidden md:flex items-center gap-2.5">

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-eco-sage hover:bg-emerald-500 text-eco-dark font-bold text-xs sm:text-sm transition shadow-sm focus:outline-none">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="p-1.5 space-y-1">
                        <!-- Info Singkat User -->
                        <div class="px-3 py-2 border-b border-stone-100 mb-1">
                            <p class="text-xs font-bold text-[#2E5339] truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-stone-500 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <!-- Profil Saya -->
                        <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:bg-[#8BB882]/15 hover:text-[#2E5339] transition group">
                            <svg class="w-4 h-4 text-stone-400 group-hover:text-[#2E5339] transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>{{ __('Profil Saya') }}</span>
                        </a>

                        <!-- Keluar -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition group">
                                <svg class="w-4 h-4 text-red-400 group-hover:text-red-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                                <span>{{ __('Keluar') }}</span>
                            </button>
                        </form>
                    </div>
                </x-slot>
            </x-dropdown>
        </div>

        <!-- Hamburger (Mobile) -->
        <div class="flex items-center md:hidden">
            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-eco-cream hover:text-eco-sage hover:bg-white/10 focus:outline-none transition">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-eco-dark border-t border-white/10">
        <div class="px-4 pt-3 pb-3 space-y-1 text-sm font-semibold">
            @if (Auth::user()->role === 'pribadi')
                <a href="{{ route('dashboard') }}#dashboard"
                    @click="open = false"
                    class="block px-3 py-2 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-eco-sage' : 'text-eco-cream/85 hover:bg-white/5 hover:text-eco-sage' }}">
                    Dashboard
                </a>
                <a href="{{ route('dashboard') }}#aksi"
                    @click="open = false"
                    class="block px-3 py-2 rounded-xl text-eco-cream/85 hover:bg-white/5 hover:text-eco-sage transition">
                    Aksi Ramah Lingkungan
                </a>
                <a href="{{ route('dashboard') }}#leaderboard"
                    @click="open = false"
                    class="block px-3 py-2 rounded-xl text-eco-cream/85 hover:bg-white/5 hover:text-eco-sage transition">
                    Leaderboard
                </a>
            @endif
        </div>

        <!-- Mobile Profile & Points -->
        <div class="px-4 pt-3 pb-4 border-t border-white/10">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <div class="font-bold text-sm text-white">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-eco-cream/70">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1.5 text-sm font-semibold">
                <!-- Profile -->
                <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-eco-cream/90 hover:bg-white/10 hover:text-eco-sage transition group">
                    <svg class="w-4 h-4 text-eco-cream/70 group-hover:text-eco-sage transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>{{ __('Profil Saya') }}</span>
                </a>

                <!-- Log Out -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-red-300/90 hover:bg-red-500/15 hover:text-red-200 transition group">
                        <svg class="w-4 h-4 text-red-300/80 group-hover:text-red-200 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>{{ __('Keluar') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>