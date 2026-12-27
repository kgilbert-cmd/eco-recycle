<x-app-layout>
    <x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-eco-sage/20 text-eco-dark border border-eco-sage/40">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                    Akun Pribadi
                </span>
                <span class="text-xs font-medium text-stone-500">
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
            </div>
            <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-eco-dark leading-tight">
                Halo, {{ Auth::user()->name }}! 👋
            </h2>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                Selamat datang di Dashboard Warga Eco-Recycle Surabaya.
            </p>
        </div>

        <!-- Aksi Cepat di Kanan -->
        <div class="flex items-center gap-2">
            <a href="{{ route('pickups.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-eco-dark text-white text-xs font-semibold hover:bg-eco-dark/90 transition">
                + Jadwalkan Setor
            </a>
        </div>
    </div>
    </x-slot>

    @php
        $user = auth()->user();
        $points = $user->points ?? 0;
        $totalPoints = $user->total_points ?? 0;
        $isSilver = $totalPoints >= 5000;
        $targetPoints = 5000;
        $progress = min(100, ($totalPoints / $targetPoints) * 100);

        // --- FILTER LEADERBOARD BULANAN DINAMIS ---
        $selectedMonth = (int) request('lb_month', now()->month);
        $selectedYear  = (int) request('lb_year', now()->year);
        $isCurrentMonth = ($selectedMonth === (int) now()->month && $selectedYear === (int) now()->year);

        // Nama bulan dalam Bahasa Indonesia
        $monthsList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $selectedMonthName = $monthsList[$selectedMonth] ?? now()->translatedFormat('F');

        // Daftar tahun otomatis: dari tahun paling lama di tabel pickups s/d tahun sekarang (otomatis update saat 2027!)
        $earliestDate = \Illuminate\Support\Facades\Schema::hasTable('pickups')
            ? \Illuminate\Support\Facades\DB::table('pickups')->min('created_at')
            : null;
        $earliestYear = $earliestDate ? \Carbon\Carbon::parse($earliestDate)->year : now()->year;
        $yearsList = range(now()->year, min((int) $earliestYear, now()->year));

        // Hitung poin dari pickups HANYA jika bukan bulan berjalan (untuk arsip bulan lalu / reset bulan baru)
        $monthlyPointsMap = collect();
        if (!$isCurrentMonth && \Illuminate\Support\Facades\Schema::hasTable('pickups')) {
            $monthlyPointsMap = \Illuminate\Support\Facades\DB::table('pickups')
                ->whereIn('status', ['selesai', 'completed', 'Selesai', 'Completed'])
                ->whereMonth('updated_at', $selectedMonth)
                ->whereYear('updated_at', $selectedYear)
                ->select('user_id', \Illuminate\Support\Facades\DB::raw('SUM(estimated_weight * 100) as monthly_points'))
                ->groupBy('user_id')
                ->pluck('monthly_points', 'user_id');
        }

        // Ambil semua warga pribadi & pasangkan poinnya
        $leaderboardUsers = \App\Models\User::where('role', 'pribadi')
            ->get()
            ->map(function ($u) use ($isCurrentMonth, $monthlyPointsMap) {
                $u->monthly_points = $isCurrentMonth
                    ? (int) ($u->total_points ?? 0)
                    : (int) ($monthlyPointsMap[$u->id] ?? 0);
                return $u;
            })
            ->sort(function ($a, $b) {
                if ($b->monthly_points !== $a->monthly_points) {
                    return $b->monthly_points <=> $a->monthly_points;
                }
                return strcmp($a->name, $b->name);
            })
            ->values();

        // Fallback jika role berbeda/kosong
        if ($leaderboardUsers->isEmpty()) {
            $leaderboardUsers = \App\Models\User::get()
                ->map(function ($u) use ($isCurrentMonth, $monthlyPointsMap) {
                    $u->monthly_points = $isCurrentMonth
                        ? (int) ($u->total_points ?? 0)
                        : (int) ($monthlyPointsMap[$u->id] ?? 0);
                    return $u;
                })
                ->sortByDesc('monthly_points')
                ->values();
        }

        $topThree = $leaderboardUsers->take(3)->values();
        $restList = $leaderboardUsers->slice(3, 7)->values();

        // Hitung peringkat user saat ini untuk bulan yang dipilih
        $myMonthlyPoints = $isCurrentMonth ? (int) $totalPoints : (int) ($monthlyPointsMap[$user->id] ?? 0);
        $myRankIndex = $leaderboardUsers->search(fn($u) => $u->id === $user->id);
        $myRank = $myRankIndex !== false ? $myRankIndex + 1 : '-';
        $aboveUser = ($myRankIndex !== false && $myRankIndex > 0) ? $leaderboardUsers[$myRankIndex - 1] : null;
        $pointsToOvertake = $aboveUser ? max(1, ($aboveUser->monthly_points - $myMonthlyPoints) + 10) : 0;
    @endphp

    <div class="py-10 bg-[#FAF9F6] min-h-screen" style="background-color: #F7F5EE;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            <!-- 1. HERO HEADER -->
            <div id="dashboard" class="scroll-mt-24 relative bg-eco-dark text-white rounded-3xl overflow-hidden shadow-lg border border-eco-sage/20">
                <div class="grid grid-cols-1 lg:grid-cols-12 min-h-[380px]">
                    
                    
                    <!-- Sisi Kiri: Informasi Poin, Tier & Tombol Aksi -->
                    <div class="lg:col-span-6 p-8 md:p-10 flex flex-col justify-between relative z-10 bg-eco-dark">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5 mb-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $isSilver ? 'bg-eco-cream text-eco-dark' : 'bg-amber-600 text-white' }}">
                                    {{ $isSilver ? '⭐ Silver Tier' : '🥉 Bronze Tier' }}
                                </span>
                                <span class="text-xs text-eco-sage font-medium">
                                    {{ $isSilver ? 'Akses penuh ke semua voucher!' : number_format($targetPoints - $totalPoints) . ' Pts lagi menuju Silver Tier' }}
                                </span>
                            </div>

                            <span class="text-xs uppercase tracking-widest text-eco-sage font-bold block mb-1">
                                Saldo Poin Eco-Recycle
                            </span>
                            <h3 class="font-heading text-4xl md:text-5xl font-bold text-white mb-2">
                                {{ number_format($points) }} <span class="text-xl font-normal text-eco-sage">Pts</span>
                            </h3>

                            @if(!$isSilver)
                                <div class="w-full max-w-sm mt-3 mb-2">
                                    <div class="w-full bg-white/10 rounded-full h-2">
                                        <div class="bg-eco-sage h-2 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>
                            @endif

                            <p class="text-sm text-eco-cream/90 leading-relaxed max-w-lg mt-3">
                                Setiap sampah yang Anda pilah dan setor membantu mengurangi beban TPA Benowo. Tukarkan poin Anda dengan voucher diskon di kafe mitra Eco-Cup terdekat.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3 mt-6 pt-5 border-t border-white/10">
                            <a href="{{ route('pickups.create') }}" class="bg-eco-sage hover:bg-emerald-600 text-eco-dark hover:text-white font-bold px-5 py-2.5 rounded-xl transition text-sm shadow-md">
                                + Setor Sampah
                            </a>
                            <a href="{{ route('vouchers.index') }}" class="bg-white/10 hover:bg-white/20 text-white font-semibold px-5 py-2.5 rounded-xl transition text-sm border border-white/20">
                                🎁 Tukar Poin ({{ $isSilver ? 'Bronze & Silver' : 'Bronze' }})
                            </a>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Foto Sampah TPA -->
                    <div class="lg:col-span-6 relative min-h-[240px] lg:min-h-full">
                        <img src="{{ asset('images/dashboard warga.jpeg') }}" alt="Kondisi Sampah TPA" class="absolute inset-0 w-full h-full object-cover object-right">
                        <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-eco-dark via-transparent via-10% to-transparent to-40%"></div>
                    </div>

                </div>
            </div>

            <!-- 2. MENU UTAMA 3R -->
            <div id="aksi" class="scroll-mt-24">
                <!-- Header Section: Pilih Aksi Ramah Lingkungan -->
                <div class="mb-5 px-1">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h3 class="font-heading font-bold text-2xl text-eco-dark tracking-tight">
                            Pilih Aksi Ramah Lingkungan
                        </h3>
                        <span class="inline-flex items-center gap-1 bg-eco-cream border border-eco-sage/40 text-eco-dark text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full">
                            <span>🌱</span> Aksi Warga
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">
                        Pilih kontribusi hijau Anda hari ini untuk Surabaya yang lebih bersih
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Card 1: Setor Sampah -->
                    <div class="bg-white rounded-2xl shadow-sm border border-eco-sage/30 flex flex-col justify-between overflow-hidden hover:shadow-md transition">
                        <!-- Bungkus padding di sini -->
                        <div class="p-3 pb-0">
                            <div class="relative w-full bg-eco-cream/40 overflow-hidden rounded-xl" style="height: 200px;">
                                <img src="{{ asset('images/1.jpg') }}"
                                    alt="Penjemputan Sampah Eco-Recycle Surabaya"
                                    class="w-full h-full object-cover object-top opacity-95 hover:opacity-100 transition">
                                <div class="absolute inset-x-0 bottom-0 h-10 bg-gradient-to-t from-white to-transparent"></div>
                            </div>
                        </div>

                        <!-- Isi Kartu -->
                        <div class="p-6 flex flex-col justify-between flex-1">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-8 h-8 bg-eco-cream rounded-lg flex items-center justify-center text-eco-dark font-bold text-base">
                                        ♻️
                                    </div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-eco-sage">Recycle</span>
                                </div>
                                <h4 class="font-heading font-semibold text-xl text-eco-dark mb-2">Penjemputan Sampah</h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Pilah sampah anorganik Anda. Pilih antar ke Eco-Hub Surabaya Barat (Drop-off) atau dijemput kurir keliling Surabaya (Pickup).
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between gap-2">
                                <a href="{{ route('pickups.create') }}" class="flex-1 text-center bg-eco-dark hover:bg-eco-dark/90 text-white font-semibold py-2.5 px-4 rounded-xl text-sm transition">
                                    + Setor Sekarang
                                </a>
                                <a href="{{ route('pickups.index') }}" class="text-center bg-eco-cream hover:bg-eco-sage/30 text-eco-dark font-semibold py-2.5 px-3 rounded-xl text-sm transition" title="Riwayat Setoran">
                                    Riwayat
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Eco-Cup & Reward -->
                    <div class="bg-white rounded-2xl shadow-sm border border-eco-sage/30 flex flex-col justify-between overflow-hidden hover:shadow-md transition">
                        <!-- Bungkus padding di sini -->
                        <div class="p-3 pb-0">
                            <div class="relative w-full bg-eco-cream/40 overflow-hidden rounded-xl" style="height: 200px;">
                                <img src="{{ asset('images/2.jpg') }}"
                                    alt="Eco-Cup & Reward Eco-Recycle Surabaya"
                                    class="w-full h-full object-cover object-top opacity-95 hover:opacity-100 transition">
                                <div class="absolute inset-x-0 bottom-0 h-10 bg-gradient-to-t from-white to-transparent"></div>
                            </div>
                        </div>

                        <!-- Isi Kartu -->
                        <div class="p-6 flex flex-col justify-between flex-1">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-8 h-8 bg-eco-cream rounded-lg flex items-center justify-center text-eco-dark font-bold text-base">
                                        ☕
                                    </div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-eco-sage">Reduce</span>
                                </div>
                                <h4 class="font-heading font-semibold text-xl text-eco-dark mb-2">Eco-Cup & Reward</h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Bawa tumbler sendiri saat jajan di kafe mitra atau tukarkan poin setoran sampah dengan voucher potongan harga minuman.
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-gray-100 grid grid-cols-2 gap-2.5">
                                <a href="{{ route('vouchers.index') }}" class="text-center bg-eco-dark hover:bg-eco-dark/90 text-white font-semibold py-2.5 px-3 rounded-xl text-sm transition flex items-center justify-center">
                                    Katalog Voucher
                                </a>
                                <button type="button" onclick="bukaScannerQr()" class="bg-eco-cream hover:bg-eco-sage/30 text-eco-dark font-semibold py-2.5 px-3 rounded-xl text-sm transition flex items-center justify-center gap-1.5 cursor-pointer" title="Scan QR Tumbler">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2m0 10v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10" />
                                    </svg>
                                    Scan QR
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. LEADERBOARD WARGA ECO-RECYCLE SURABAYA -->
            <div id="leaderboard" class="bg-white rounded-3xl shadow-sm border border-eco-sage/30 overflow-hidden">
                <!-- Header Leaderboard -->
                <div class="bg-eco-dark text-white p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <div>
                        <span class="text-xs uppercase tracking-widest text-eco-sage font-bold block mb-1">
                            🏆 Papan Peringkat Pahlawan Lingkungan
                        </span>
                        <h3 class="font-heading text-2xl font-bold text-white">
                            Leaderboard Warga — {{ $selectedMonthName }} {{ $selectedYear }}
                        </h3>
                        <p class="text-xs text-eco-cream/80 mt-1">
                            Peringkat dihitung berdasarkan poin setor sampah bulan ini dan otomatis reset setiap ganti bulan.
                        </p>

                        <!-- 2 Dropdown Filter Bulan & Tahun -->
                        <form method="GET" action="{{ route('dashboard') }}#leaderboard" class="flex flex-wrap items-center gap-2.5 mt-4">
                            <select name="lb_month" onchange="this.form.submit()"
                                    class="text-xs font-semibold rounded-xl border border-white/20 bg-white/10 text-white pl-3.5 pr-9 py-2 focus:outline-none focus:ring-2 focus:ring-eco-sage cursor-pointer">
                                @foreach($monthsList as $num => $name)
                                    <option value="{{ $num }}" class="text-eco-dark bg-white" {{ $selectedMonth === $num ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="lb_year" onchange="this.form.submit()"
                                    class="text-xs font-semibold rounded-xl border border-white/20 bg-white/10 text-white pl-3.5 pr-9 py-2 focus:outline-none focus:ring-2 focus:ring-eco-sage cursor-pointer">
                                @foreach($yearsList as $yr)
                                    <option value="{{ $yr }}" class="text-eco-dark bg-white" {{ $selectedYear === $yr ? 'selected' : '' }}>
                                        {{ $yr }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <!-- Status Peringkat User Login -->
                    <div class="bg-white/10 border border-white/15 rounded-2xl px-5 py-3.5 text-left md:text-right">
                        <span class="text-[11px] uppercase tracking-wider text-eco-sage font-bold block">Peringkat Anda Saat Ini</span>
                        <div class="flex items-baseline md:justify-end gap-2 mt-0.5">
                            <span class="font-heading text-2xl font-bold text-white">#{{ $myRank }}</span>
                            <span class="text-xs text-eco-cream/80">dari {{ $leaderboardUsers->count() }} warga</span>
                        </div>
                        @if($aboveUser)
                            <p class="text-[11px] text-eco-sage mt-0.5">
                                Butuh <strong>+{{ number_format($pointsToOvertake) }} Pts</strong> lagi untuk menyalip {{ Str::words($aboveUser->name, 2, '') }}!
                            </p>
                        @elseif($myRank === 1)
                            <p class="text-[11px] text-amber-300 font-semibold mt-0.5">
                                👑 Anda berada di puncak klasemen!
                            </p>
                        @endif
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-8">
                    <!-- PODIUM TOP 3 -->
                    @if($topThree->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                            @foreach($topThree as $index => $leader)
                                @php
                                    $rank = $index + 1;
                                    $isCurrentUser = $leader->id === $user->id;
                                    $leaderTier = ($leader->total_points ?? 0) >= 5000 ? 'Silver Tier' : 'Bronze Tier';
                                @endphp

                                <div class="relative rounded-2xl p-5 border-2 transition {{ $rank === 1 ? 'bg-eco-cream/80 border-amber-400 shadow-md md:-mt-3' : 'bg-gray-50/70 border-eco-sage/30' }} {{ $isCurrentUser ? 'ring-2 ring-eco-dark' : '' }}">
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                                            {{ $rank === 1 ? 'bg-amber-400 text-eco-dark' : '' }}
                                            {{ $rank === 2 ? 'bg-gray-200 text-gray-800' : '' }}
                                            {{ $rank === 3 ? 'bg-amber-700/15 text-amber-900' : '' }}">
                                            @if($rank === 1) 🥇 Juara 1
                                            @elseif($rank === 2) 🥈 Juara 2
                                            @else 🥉 Juara 3
                                            @endif
                                        </span>

                                        @if($isCurrentUser)
                                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-eco-dark text-eco-cream">Anda</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-full bg-eco-dark text-eco-cream font-heading font-bold flex items-center justify-center text-base shrink-0">
                                            {{ strtoupper(substr($leader->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-heading font-bold text-eco-dark text-base truncate">{{ $leader->name }}</h4>
                                            <span class="text-xs text-gray-500 block">{{ $leaderTier }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-gray-200/70 flex items-baseline justify-between">
                                        <span class="text-xs text-gray-500 font-medium">Total Poin</span>
                                        <span class="font-heading font-bold text-lg text-eco-dark">
                                            {{ number_format($leader->monthly_points ?? 0) }} <span class="text-xs font-normal text-eco-sage">Pts</span>
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- DAFTAR PERINGKAT 4 - 10 -->
                    @if($restList->isNotEmpty())
                        <div class="overflow-x-auto border border-gray-100 rounded-2xl">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-eco-cream/60 text-eco-dark text-xs uppercase tracking-wider border-b border-gray-100">
                                        <th class="py-3.5 px-4 font-bold w-16">Peringkat</th>
                                        <th class="py-3.5 px-4 font-bold">Nama Warga</th>
                                        <th class="py-3.5 px-4 font-bold">Status Tier</th>
                                        <th class="py-3.5 px-4 font-bold text-right">Total Poin</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-sm">
                                    @foreach($restList as $idx => $member)
                                        @php
                                            $rankNum = $idx + 4;
                                            $isMe = $member->id === $user->id;
                                            $memberSilver = ($member->total_points ?? 0) >= 5000;
                                        @endphp
                                        <tr class="{{ $isMe ? 'bg-eco-cream/70 font-semibold' : 'hover:bg-gray-50' }} transition">
                                            <td class="py-3.5 px-4 font-heading font-bold text-eco-dark">#{{ $rankNum }}</td>
                                            <td class="py-3.5 px-4 text-eco-dark">
                                                {{ $member->name }}
                                                @if($isMe)
                                                    <span class="ml-1.5 text-[10px] font-bold px-2 py-0.5 rounded-full bg-eco-dark text-eco-cream">Anda</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $memberSilver ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                    {{ $memberSilver ? '⭐ Silver' : '🥉 Bronze' }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-right font-heading font-bold text-eco-dark">
                                                {{ number_format($member->monthly_points ?? 0) }} <span class="text-xs font-normal text-gray-500">Pts</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        let html5QrScanner = null;

        function bukaScannerQr() {
            Swal.fire({
                showCloseButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Tutup Kamera',
                buttonsStyling: false,
                width: '24rem',
                html: `
                    <div class="text-center pt-1">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-[#2E5339] bg-[#8BB882]/40 px-2.5 py-0.5 rounded-full mb-2">
                            Eco-Cup & Reward
                        </span>
                        <h3 class="text-lg font-extrabold text-[#2E5339]">Scan QR Kafe</h3>
                        <p class="text-xs text-stone-500 mt-1 mb-3">
                            Arahkan kamera ke QR Code dinamis di layar kasir kafe mitra.
                        </p>
                        <div class="rounded-2xl overflow-hidden border border-stone-200 bg-black">
                            <div id="qr-reader" class="w-full"></div>
                        </div>
                        <p id="qr-status-text" class="text-[11px] text-stone-500 mt-2">
                            Menunggu izin akses kamera...
                        </p>
                    </div>
                `,
                didOpen: () => {
                    html5QrScanner = new Html5Qrcode("qr-reader");
                    const statusEl = document.getElementById('qr-status-text');

                    html5QrScanner.start(
                        { facingMode: "environment" },
                        { fps: 10, qrbox: { width: 200, height: 200 } },
                        (decodedText) => {
                            if (statusEl) statusEl.textContent = "QR terbaca! Memproses klaim...";
                            html5QrScanner.stop().then(() => {
                                Swal.close();

                                if (decodedText.includes('/tumbler/claim/')) {
                                    window.location.href = decodedText;
                                } else {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'QR Tidak Dikenali',
                                        text: 'Pastikan kamu memindai QR Program Bawa Tumbler dari kafe mitra Eco-Recycle.',
                                        confirmButtonColor: '#2E5339'
                                    });
                                }
                            }).catch(err => console.error(err));
                        },
                        () => {}
                    ).then(() => {
                        if (statusEl) statusEl.textContent = "Kamera aktif — arahkan ke QR Code.";
                    }).catch(() => {
                        if (statusEl) statusEl.textContent = "Kamera tidak dapat diakses. Pastikan izin kamera di browser diaktifkan.";
                    });
                },
                willClose: () => {
                    if (html5QrScanner && html5QrScanner.isScanning) {
                        html5QrScanner.stop().catch(() => {});
                    }
                },
                customClass: {
                    popup: 'rounded-3xl bg-[#FAF9F6] border border-stone-200 p-5',
                    htmlContainer: '!m-0 !p-0',
                    confirmButton: 'w-full mt-4 py-2.5 px-4 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-[#F3EDE0] font-bold text-xs transition cursor-pointer'
                }
            });
        }
    </script>
</x-app-layout>