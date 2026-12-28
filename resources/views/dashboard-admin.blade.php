<x-app-layout>
    <!-- Chart.js untuk Grafik Statistik Admin -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <!-- Leaflet CSS & JS (Peta Gratis Tanpa API Key) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @php
        // 1. Ambil seluruh data transaksi setor sampah & user
        $allPickups = \App\Models\Pickup::with('user')
            ->orderByDesc('created_at')
            ->get();

        $totalWarga = \App\Models\User::where('role', 'pribadi')->count();
        $totalKurir = \App\Models\User::where('role', 'mitra_kurir')->count();
        $totalKafe  = \App\Models\User::where('role', 'mitra_kafe')->count();

        $completedPickups = $allPickups->whereIn('status', ['selesai', 'completed']);
        $pendingPickups   = $allPickups->whereNotIn('status', ['selesai', 'completed', 'rejected', 'ditolak', 'cancelled']);

        $totalWeightCompleted = $completedPickups->sum('estimated_weight');
        $totalWeightAll       = $allPickups->sum('estimated_weight');

        // 2. Hitung Total Emisi Karbon (CO2e) yang berhasil dicegah dari sampah selesai
        $co2Factors = [
            'plastik' => 2.5,
            'kertas'  => 1.3,
            'logam'   => 8.0,
            'kaca'    => 0.8,
        ];

        $totalCo2Saved = 0;
        $categoryWeights = [
            'Plastik'         => 0,
            'Kertas & Kardus' => 0,
            'Logam & Kaleng'  => 0,
            'Kaca'            => 0,
        ];

        foreach ($allPickups as $p) {
            $type = strtolower($p->waste_type ?? '');
            $w = (float) $p->estimated_weight;

            if (str_contains($type, 'plastik')) {
                $categoryWeights['Plastik'] += $w;
                if (in_array($p->status, ['selesai', 'completed'])) $totalCo2Saved += $w * $co2Factors['plastik'];
            } elseif (str_contains($type, 'kertas') || str_contains($type, 'kardus')) {
                $categoryWeights['Kertas & Kardus'] += $w;
                if (in_array($p->status, ['selesai', 'completed'])) $totalCo2Saved += $w * $co2Factors['kertas'];
            } elseif (str_contains($type, 'logam') || str_contains($type, 'kaleng')) {
                $categoryWeights['Logam & Kaleng'] += $w;
                if (in_array($p->status, ['selesai', 'completed'])) $totalCo2Saved += $w * $co2Factors['logam'];
            } else {
                $categoryWeights['Kaca'] += $w;
                if (in_array($p->status, ['selesai', 'completed'])) $totalCo2Saved += $w * $co2Factors['kaca'];
            }
        }

        // 3. Sebaran 5 Zona Surabaya & Metode (Pickup vs Drop-off)
        $zoneCounts = [
            'Surabaya Barat'   => 0,
            'Surabaya Pusat'   => 0,
            'Surabaya Timur'   => 0,
            'Surabaya Selatan' => 0,
            'Surabaya Utara'   => 0,
        ];
        $dropoffCount = 0;
        $pickupCount  = 0;

        foreach ($allPickups as $p) {
            $addr = strtolower($p->address ?? '');
            if (str_starts_with($addr, '[drop-off')) {
                $dropoffCount++;
            } else {
                $pickupCount++;
            }

            if (str_contains($addr, 'barat') || str_contains($addr, 'sambikerep') || str_contains($addr, 'lontar') || str_contains($addr, 'lakarsantri')) {
                $zoneCounts['Surabaya Barat']++;
            } elseif (str_contains($addr, 'timur') || str_contains($addr, 'sukolilo') || str_contains($addr, 'gubeng') || str_contains($addr, 'rungkut') || str_contains($addr, 'mulyorejo')) {
                $zoneCounts['Surabaya Timur']++;
            } elseif (str_contains($addr, 'selatan') || str_contains($addr, 'wonokromo') || str_contains($addr, 'gayungan') || str_contains($addr, 'ketintang') || str_contains($addr, 'wiyung')) {
                $zoneCounts['Surabaya Selatan']++;
            } elseif (str_contains($addr, 'utara') || str_contains($addr, 'kenjeran') || str_contains($addr, 'krembangan') || str_contains($addr, 'semampir') || str_contains($addr, 'bulak')) {
                $zoneCounts['Surabaya Utara']++;
            } else {
                $zoneCounts['Surabaya Pusat']++;
            }
        }

        // 4. Data Tren 7 Hari Terakhir untuk Grafik Garis/Batang
        $dailyLabels = [];
        $dailyWeights = [];
        $dailyRequests = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $dailyLabels[] = $date->translatedFormat('d M');

            $dayItems = $allPickups->filter(function ($item) use ($dateStr) {
                return $item->created_at && $item->created_at->format('Y-m-d') === $dateStr;
            });

            $dailyRequests[] = $dayItems->count();
            $dailyWeights[]  = round($dayItems->sum('estimated_weight'), 1);
        }
    @endphp

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-eco-dark text-eco-cream text-[11px] font-bold uppercase tracking-wider">
                        🛡️ Pusat Kendali Admin
                    </span>
                    <span class="text-xs text-gray-500 font-semibold">Eco-Recycle Kota Surabaya</span>
                </div>
                <h2 class="font-heading font-extrabold text-2xl text-eco-dark mt-1 leading-tight">
                    Analitik Setor Sampah & Monitoring Permintaan
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
            @include('admin.dropoff-modal')

                <div class="flex items-center gap-2.5 bg-white px-4 py-2.5 rounded-2xl border border-eco-sage/40 shadow-xs text-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="font-bold text-eco-dark">Live Data:</span>
                    <span class="text-gray-600">{{ $allPickups->count() }} Total Transaksi Tercatat</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-eco-cream min-h-screen" style="background-color: #F7F5EE;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- 1. KARTU KPI UTAMA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Total Berat Selesai -->
                <div class="bg-eco-dark text-white p-6 rounded-3xl shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-eco-sage">Sampah Terkelola</span>
                        <span class="text-xl">♻️</span>
                    </div>
                    <div class="mt-3">
                        <p class="font-heading font-extrabold text-3xl text-eco-cream">
                            {{ number_format($totalWeightCompleted, 1) }} <span class="text-sm font-normal text-eco-sage">kg</span>
                        </p>
                        <p class="text-[11px] text-eco-cream/75 mt-1">
                            Dari {{ number_format($totalWeightAll, 1) }} kg total pengajuan masuk
                        </p>
                    </div>
                </div>

                <!-- Emisi Karbon Dicegah -->
                <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Emisi Karbon Dicegah</span>
                        <span class="text-xl">🌍</span>
                    </div>
                    <div class="mt-3">
                        <p class="font-heading font-extrabold text-3xl text-eco-dark">
                            {{ number_format($totalCo2Saved, 1) }} <span class="text-sm font-normal text-gray-500">kg CO₂e</span>
                        </p>
                        <p class="text-[11px] text-emerald-700 font-semibold mt-1">
                            Setara ~{{ number_format($totalCo2Saved / 21, 1) }} pohon dewasa/thn
                        </p>
                    </div>
                </div>

                <!-- Status Permintaan -->
                <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Permintaan Customer</span>
                        <span class="text-xl">📦</span>
                    </div>
                    <div class="mt-3">
                        <p class="font-heading font-extrabold text-3xl text-eco-dark">
                            {{ $allPickups->count() }} <span class="text-sm font-normal text-gray-500">Order</span>
                        </p>
                        <div class="flex items-center gap-2 mt-1 text-[11px] font-bold">
                            <span class="text-emerald-700">✓ {{ $completedPickups->count() }} Selesai</span>
                            <span class="text-gray-300">•</span>
                            <span class="text-amber-700">⏳ {{ $pendingPickups->count() }} Antrean</span>
                        </div>
                    </div>
                </div>

                <!-- Ekosistem Pengguna -->
                <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Ekosistem Surabaya</span>
                        <span class="text-xl">👥</span>
                    </div>
                    <div class="mt-3">
                        <p class="font-heading font-extrabold text-3xl text-eco-dark">
                            {{ $totalWarga }} <span class="text-sm font-normal text-gray-500">Warga</span>
                        </p>
                        <p class="text-[11px] text-gray-500 font-semibold mt-1">
                            {{ $totalKurir }} Armada Kurir • {{ $totalKafe }} Kafe Mitra
                        </p>
                    </div>
                </div>
            </div>

            <!-- 2. BARIS GRAFIK ANALITIK UTAMA -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Grafik Tren Harian (2/3 Lebar) -->
                <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div>
                            <h3 class="font-heading font-bold text-lg text-eco-dark">
                                📈 Tren Permintaan & Volume Setor Sampah (7 Hari Terakhir)
                            </h3>
                            <p class="text-xs text-gray-500">
                                Perbandingan total berat sampah masuk (kg) dan frekuensi permintaan harian.
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-eco-cream text-eco-dark text-xs font-bold">
                            Pickup: {{ $pickupCount }} • Drop-off: {{ $dropoffCount }}
                        </span>
                    </div>
                    <div class="relative h-72 w-full">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <!-- Grafik Donat Komposisi Jenis Sampah (1/3 Lebar) -->
                <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs flex flex-col justify-between min-w-0">
                    <div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">
                            🍩 Komposisi Kategori Sampah
                        </h3>
                        <p class="text-xs text-gray-500 mb-4">
                            Proporsi berat (kg) berdasarkan jenis material.
                        </p>
                    </div>
                    <div class="relative h-56 w-full flex items-center justify-center">
                        <canvas id="categoryChart"></canvas>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mt-4 pt-3 border-t border-gray-100 text-xs">
                        @foreach ($categoryWeights as $catName => $catWeight)
                            <div class="flex items-center justify-between bg-eco-cream/60 px-2.5 py-1.5 rounded-xl">
                                <span class="text-gray-600 font-medium">{{ $catName }}</span>
                                <span class="font-extrabold text-eco-dark">{{ number_format($catWeight, 1) }} kg</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- BARIS 2: PETA LOKASI TERAKHIR PENJEMPUTAN KURIR (FULL WIDTH) -->
            <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">
                            📍 Lokasi Terakhir Penjemputan Kurir
                        </h3>
                        <p class="text-xs text-gray-500">
                            Pilih kurir di bawah untuk fokus ke titik koordinat terakhir armada.
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-eco-cream text-eco-dark text-xs font-bold self-start sm:self-auto">
                        5 Armada Surabaya
                    </span>
                </div>

                @php
                    $sortedCouriers = collect($courierLocations ?? [])
                        ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
                        ->values();
                @endphp

                <!-- Pilihan Filter Kurir -->
                <div class="flex flex-wrap items-center gap-2" id="courierFilterButtons">
                    <button type="button"
                            data-zone="all"
                            class="courier-btn px-3 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer bg-eco-dark text-white shadow-xs">
                        🗺️ Semua Armada
                    </button>
                    @foreach ($sortedCouriers as $courier)
                        <button type="button"
                                data-zone="{{ $courier['zone'] }}"
                                class="courier-btn px-3 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer bg-eco-cream/70 text-eco-dark hover:bg-eco-sage/40 border border-eco-sage/30">
                            🚚 {{ $courier['name'] }}
                        </button>
                    @endforeach
                </div>

                <div id="admin-courier-map" class="w-full h-96 rounded-2xl z-0 border border-gray-200"></div>
            </div>

            <!-- BARIS 1: GRID 2 KOLOM (DISTRIBUSI WILAYAH & LOG KETERLAMBATAN) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                <!-- KIRI: Distribusi Permintaan per Wilayah Surabaya (7/12) -->
                <div class="lg:col-span-7 bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs flex flex-col">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <h3 class="font-heading font-bold text-lg text-eco-dark">
                                🗺️ Distribusi Permintaan per Wilayah Surabaya
                            </h3>
                            <p class="text-xs text-gray-500">
                                Pemantauan beban penjemputan di 5 zona operasional kurir Surabaya.
                            </p>
                        </div>
                    </div>
                    <div class="h-64 w-full flex-1">
                        <canvas id="zoneChart"></canvas>
                    </div>
                </div>

                <!-- KANAN: Log Keterlambatan Konfirmasi Kurir (5/12) -->
                <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs flex flex-col space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <div>
                            <h3 class="font-heading font-bold text-lg text-eco-dark">
                                ⚠️ Log Keterlambatan Kurir
                            </h3>
                            <p class="text-xs text-gray-500">
                                Konfirmasi pickup melewati tanggal jadwal.
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-extrabold whitespace-nowrap">
                            {{ $lateLogs->count() }} Kasus
                        </span>
                    </div>

                    <div class="flex-1 overflow-y-auto rounded-xl border border-gray-100 pr-1" style="max-height: 280px;">
                        <div class="divide-y divide-gray-100 text-xs">
                            @forelse ($lateLogs as $log)
                                <div class="p-3.5 hover:bg-eco-cream/40 transition space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-bold text-eco-dark truncate">
                                            {{ $log->user->name ?? 'Warga Surabaya' }}
                                        </p>
                                        <span class="text-[10px] text-gray-400 whitespace-nowrap">
                                            {{ $log->completed_at ? \Carbon\Carbon::parse($log->completed_at)->format('d M, H:i') : '-' }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-gray-500 line-clamp-1">
                                        {{ $log->address }}
                                    </p>
                                    <p class="text-[11px] text-red-700 font-semibold bg-red-50/80 px-2.5 py-1.5 rounded-lg border border-red-100">
                                        {{ $log->late_completion_reason }}
                                    </p>
                                </div>
                            @empty
                                <div class="py-12 px-4 text-center text-gray-400">
                                    Belum ada kurir yang terlambat menyelesaikan tugas.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. TABEL SELURUH PERMINTAAN CUSTOMER -->
            <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">
                            📋 Daftar Lengkap Permintaan Customer
                        </h3>
                        <p class="text-xs text-gray-500">
                            Pantau detail warga, kategori sampah, berat, metode setor, dan status penyelesaian kurir.
                        </p>
                    </div>

                    <!-- Filter & Pencarian Cepat -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <input type="text" id="adminSearchInput" placeholder="Cari nama warga / alamat..."
                               class="rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs py-2 px-3.5 w-56">

                        <select id="adminStatusFilter"
                                class="rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs py-2 px-3 font-semibold text-eco-dark">
                            <option value="all">Semua Status</option>
                            <option value="pending">Menunggu / Proses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-100" style="max-height: 420px; overflow-y: auto;">
                    <table class="w-full text-left border-collapse" id="adminRequestsTable">
                        <thead class="bg-white shadow-sm" style="position: sticky; top: 0; z-index: 10;">
                            <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                <th class="py-3 px-3">Tanggal</th>
                                <th class="py-3 px-3">Customer</th>
                                <th class="py-3 px-3">Metode & Lokasi</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3 text-right">Berat</th>
                                <th class="py-3 px-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($allPickups as $item)
                                @php
                                    $isDone = in_array($item->status, ['selesai', 'completed']);
                                    $isDropoff = str_starts_with($item->address ?? '', '[DROP-OFF');

                                    $statusLabel = match(strtolower($item->status)) {
                                        'pending' => 'Pending',
                                        'menunggu_konfirmasi_reschedule' => 'Menunggu Konfirmasi Reschedule',
                                        'completed', 'selesai' => 'Selesai',
                                        default => ucwords(str_replace('_', ' ', $item->status)),
                                    };

                                    $statusClass = match(strtolower($item->status)) {
                                        'menunggu_konfirmasi_reschedule' => 'bg-blue-100 text-blue-800',
                                        'completed', 'selesai' => 'bg-emerald-100 text-emerald-800',
                                        default => 'bg-amber-100 text-amber-800',
                                    };
                                @endphp
                                <tr class="hover:bg-eco-cream/40 transition request-row"
                                    data-status="{{ $isDone ? 'selesai' : 'pending' }}"
                                    data-search="{{ strtolower(($item->user->name ?? '') . ' ' . $item->address . ' ' . $item->waste_type) }}">
                                    <td class="py-3.5 px-3 whitespace-nowrap text-gray-500 font-medium">
                                        {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <p class="font-bold text-eco-dark">{{ $item->user->name ?? 'Warga Surabaya' }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $item->user->email ?? '' }}</p>
                                    </td>
                                    <td class="py-3.5 px-3 max-w-xs">
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-extrabold mb-1 {{ $isDropoff ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ $isDropoff ? '🏢 Drop-off Hub' : '🚚 Pickup Kurir' }}
                                        </span>
                                        <p class="text-gray-700 leading-snug line-clamp-2">{{ $item->address }}</p>
                                    </td>
                                    <td class="py-3.5 px-3 font-semibold text-eco-dark whitespace-nowrap">
                                        {{ $item->waste_type }}
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-heading font-extrabold text-eco-dark whitespace-nowrap">
                                        {{ number_format($item->estimated_weight, 1) }} kg
                                    </td>
                                    <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                        @if ($isDone)
                                            <span class="px-3 py-1 rounded-full {{ $statusClass }} font-extrabold text-[11px]">
                                                ✓ {{ $statusLabel }}
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full {{ $statusClass }} font-extrabold text-[11px]">
                                                {{ strtolower($item->status) === 'menunggu_konfirmasi_reschedule' ? '📅' : '⏳' }} {{ $statusLabel }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-gray-400">
                                        Belum ada data permintaan setor sampah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 6. TABEL PENGAJUAN KERJA SAMA KAFE -->
            <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">
                            ☕ Pengajuan Kerja Sama Kafe (Mitra Eco-Cup)
                        </h3>
                        <p class="text-xs text-gray-500">
                            Verifikasi pengajuan kemitraan kafe untuk mengaktifkan akun login mitra.
                        </p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-eco-cream text-eco-dark text-xs font-bold self-start">
                        {{ $partnerships->where('status', 'pending')->count() }} Menunggu
                    </span>
                </div>

                @if ($partnerships->isEmpty())
                    <div class="text-center py-8 text-xs text-gray-400">
                        Belum ada pengajuan kerja sama kafe yang masuk.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                    <th class="py-3 px-3">Kafe & PIC</th>
                                    <th class="py-3 px-3">Kontak</th>
                                    <th class="py-3 px-3">Zona & Alamat</th>
                                    <th class="py-3 px-3">Usulan Promo</th>
                                    <th class="py-3 px-3 text-center">Status</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($partnerships as $item)
                                    <tr class="hover:bg-eco-cream/40 transition">
                                        <td class="py-3.5 px-3 align-top">
                                            <p class="font-bold text-eco-dark">{{ $item->cafe_name }}</p>
                                            <p class="text-[11px] text-gray-500">PIC: {{ $item->pic_name }}</p>
                                        </td>
                                        <td class="py-3.5 px-3 align-top">
                                            <p class="text-gray-800">{{ $item->email }}</p>
                                            <p class="text-[11px] text-gray-500 mt-0.5">WA: {{ $item->whatsapp }}</p>
                                        </td>
                                        <td class="py-3.5 px-3 align-top max-w-[200px]">
                                            <span class="inline-block font-semibold text-emerald-800 mb-0.5">{{ $item->zone }}</span>
                                            <p class="text-gray-600 leading-snug">{{ $item->address }}</p>
                                        </td>
                                        <td class="py-3.5 px-3 align-top text-gray-600">
                                            {{ $item->promo_proposal ?: '-' }}
                                        </td>
                                        <td class="py-3.5 px-3 align-top text-center">
                                            @if ($item->status === 'pending')
                                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-[11px]">Pending</span>
                                            @elseif ($item->status === 'approved')
                                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">Approved</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-800 font-bold text-[11px]">Rejected</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-3 align-top text-right whitespace-nowrap">
                                            @if ($item->status === 'pending')
                                                <div class="inline-flex items-center gap-2">
                                                    <button type="button"
                                                            onclick="openCafeModal('approve', '{{ route('admin.partnerships.approve', $item) }}', '{{ addslashes($item->cafe_name) }}')"
                                                            class="px-3.5 py-1.5 rounded-xl bg-eco-dark text-white text-[11px] font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md active:translate-y-0 cursor-pointer">
                                                        Setujui
                                                    </button>

                                                    <button type="button"
                                                            onclick="openCafeModal('reject', '{{ route('admin.partnerships.reject', $item) }}', '{{ addslashes($item->cafe_name) }}')"
                                                            class="px-3.5 py-1.5 rounded-xl bg-red-50 text-red-700 border border-red-200 text-[11px] font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-red-600 hover:text-white hover:border-red-600 hover:shadow-md active:translate-y-0 cursor-pointer">
                                                        Tolak
                                                    </button>
                                                </div>
                                            @else
                                                <a href="{{ route('admin.partnerships.edit', $item) }}"
                                                   class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-white border border-gray-300 text-gray-700 text-[11px] font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-eco-dark hover:text-white hover:border-eco-dark hover:shadow-md active:translate-y-0 cursor-pointer">
                                                    Edit
                                                </a>
                                            @endif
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

    <!-- CUSTOM MODAL KONFIRMASI KEMITRAAN KAFE -->
    <div id="cafeConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-white w-full max-w-md rounded-3xl border border-eco-sage/40 shadow-xl overflow-hidden transform transition-all">
            <div class="p-6 pb-4 text-center">
                <div id="modalIconWrap" class="w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl bg-emerald-50 text-eco-dark">
                    <span id="modalIcon">☕</span>
                </div>
                <h3 id="modalTitle" class="font-heading font-extrabold text-xl text-eco-dark">
                    Konfirmasi Persetujuan
                </h3>
                <p id="modalMessage" class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                    Apakah Anda yakin?
                </p>
            </div>

            <form id="modalActionForm" method="POST" action="" class="bg-eco-cream/60 px-6 py-4 flex items-center justify-end gap-2.5 border-t border-gray-100">
                @csrf
                <button type="button"
                        onclick="closeCafeModal()"
                        class="px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-gray-700 text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-gray-100 hover:border-gray-300 hover:shadow-sm active:translate-y-0 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        id="modalSubmitBtn"
                        class="px-5 py-2.5 rounded-xl bg-eco-dark hover:bg-emerald-900 text-white text-xs font-bold transition cursor-pointer shadow-xs">
                    Ya, Setujui
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL SUKSES ADMIN -->
    @if (session('success'))
        <style>
            @keyframes modalFadeIn { from { opacity: 0; } to { opacity: 1; } }
            @keyframes modalPopIn { from { opacity: 0; transform: scale(0.92) translateY(12px); } to { opacity: 1; transform: scale(1) translateY(0); } }
            @keyframes modalFadeOut { from { opacity: 1; } to { opacity: 0; } }
            @keyframes modalPopOut { from { opacity: 1; transform: scale(1) translateY(0); } to { opacity: 0; transform: scale(0.92) translateY(12px); } }
            .animate-modal-bg-in { animation: modalFadeIn 0.25s ease-out forwards; }
            .animate-modal-box-in { animation: modalPopIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
            .animate-modal-bg-out { animation: modalFadeOut 0.2s ease-in forwards; }
            .animate-modal-box-out { animation: modalPopOut 0.2s ease-in forwards; }
        </style>

        <div id="adminSuccessModal"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs animate-modal-bg-in">
            <div id="adminSuccessBox"
                 class="bg-white w-full max-w-md rounded-3xl border border-eco-sage/40 shadow-xl overflow-hidden text-center animate-modal-box-in">
                <div class="p-6 pb-4">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl bg-emerald-100 text-eco-dark">
                        ✅
                    </div>
                    <h3 class="font-heading font-extrabold text-xl text-eco-dark">
                        Berhasil!
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                        {{ session('success') }}
                    </p>
                </div>

                <div class="bg-eco-cream/60 px-6 py-4 flex justify-center border-t border-gray-100">
                    <button type="button"
                            onclick="closeAdminSuccessModal()"
                            class="px-8 py-2.5 rounded-xl bg-eco-dark text-white text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md active:translate-y-0 cursor-pointer">
                        Oke
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- SELURUH SCRIPT (CHART, MAP, FILTER, MODAL) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Grafik Tren 7 Hari Terakhir
            const trendCtx = document.getElementById('trendChart').getContext('2d');
            new Chart(trendCtx, {
                type: 'bar',
                data: {
                    labels: @json($dailyLabels),
                    datasets: [
                        {
                            label: 'Total Berat Sampah (kg)',
                            data: @json($dailyWeights),
                            backgroundColor: '#1B4332',
                            borderRadius: 8,
                            order: 2,
                        },
                        {
                            label: 'Jumlah Permintaan',
                            data: @json($dailyRequests),
                            type: 'line',
                            borderColor: '#D97706',
                            backgroundColor: '#D97706',
                            borderWidth: 3,
                            tension: 0.35,
                            pointRadius: 4,
                            yAxisID: 'y1',
                            order: 1,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { font: { family: 'DM Sans', weight: 'bold' } } }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: { display: true, text: 'Berat (kg)', font: { size: 11 } },
                            grid: { color: '#F3F4F6' }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            ticks: { stepSize: 1 },
                            title: { display: true, text: 'Order', font: { size: 11 } },
                            grid: { drawOnChartArea: false }
                        }
                    }
                }
            });

            // 2. Grafik Donat Komposisi Kategori Sampah
            const catCtx = document.getElementById('categoryChart').getContext('2d');
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($categoryWeights)),
                    datasets: [{
                        data: @json(array_values($categoryWeights)),
                        backgroundColor: ['#1B4332', '#52B788', '#D97706', '#2D6A4F'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11, family: 'DM Sans' } } }
                    }
                }
            });

            // 3. Grafik Sebaran 5 Zona Surabaya
            const zoneCtx = document.getElementById('zoneChart').getContext('2d');
            new Chart(zoneCtx, {
                type: 'bar',
                data: {
                    labels: @json(array_keys($zoneCounts)),
                    datasets: [{
                        label: 'Jumlah Permintaan per Zona',
                        data: @json(array_values($zoneCounts)),
                        backgroundColor: ['#2D6A4F', '#1B4332', '#40916C', '#52B788', '#74C69D'],
                        borderRadius: 10,
                        barThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#F3F4F6' } },
                        y: { grid: { display: false }, ticks: { font: { weight: 'bold', family: 'DM Sans' } } }
                    }
                }
            });

            // 4. Peta Leaflet Lokasi Terakhir Kurir + Filter Pilihan Kurir
            const mapEl = document.getElementById('admin-courier-map');
            if (mapEl && typeof L !== 'undefined') {
                const map = L.map('admin-courier-map').setView([-7.2655, 112.7418], 12);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const couriers = @json($courierLocations ?? []);
                const markersByZone = {};
                const allBounds = [];

                // Buat marker untuk setiap kurir
                couriers.forEach(c => {
                    if (c.lat && c.lng) {
                        const marker = L.marker([c.lat, c.lng])
                            .addTo(map)
                            .bindPopup(`
                                <div style="font-size: 13px; line-height: 1.5;">
                                    <strong>${c.name}</strong><br>
                                    <span style="color:#4b5563;">Zona: ${c.zone}</span><br>
                                    <span>Lokasi: ${c.address}</span><br>
                                    <span>Status: <b>${c.status}</b> (${c.updated_at})</span>
                                </div>
                            `);
                        markersByZone[c.zone] = marker;
                        allBounds.push([c.lat, c.lng]);
                    }
                });

                if (allBounds.length > 0) {
                    map.fitBounds(allBounds, { padding: [35, 35] });
                }

                // Aksi saat tombol filter kurir diklik
                const filterBtns = document.querySelectorAll('.courier-btn');
                filterBtns.forEach(btn => {
                    btn.addEventListener('click', function () {
                        const selectedZone = this.dataset.zone;

                        // Ubah gaya tombol aktif
                        filterBtns.forEach(b => {
                            b.className = 'courier-btn px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-eco-cream/70 text-eco-dark hover:bg-eco-sage/40 border border-eco-sage/30';
                        });
                        this.className = 'courier-btn px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer bg-eco-dark text-white shadow-xs';

                        // Tampilkan semua marker atau fokus ke 1 kurir
                        if (selectedZone === 'all') {
                            Object.values(markersByZone).forEach(m => m.addTo(map));
                            if (allBounds.length > 0) {
                                map.fitBounds(allBounds, { padding: [35, 35] });
                            }
                        } else {
                            Object.entries(markersByZone).forEach(([zone, m]) => {
                                if (zone === selectedZone) {
                                    m.addTo(map);
                                    map.flyTo(m.getLatLng(), 15, { duration: 0.8 });
                                    m.openPopup();
                                } else {
                                    map.removeLayer(m);
                                }
                            });
                        }
                    });
                });
            }

            // 5. Filter Pencarian & Status Tabel Permintaan
            const searchInput = document.getElementById('adminSearchInput');
            const statusFilter = document.getElementById('adminStatusFilter');
            const rows = document.querySelectorAll('.request-row');

            function filterRequests() {
                const keyword = (searchInput?.value || '').toLowerCase().trim();
                const statusVal = statusFilter?.value || 'all';

                rows.forEach(row => {
                    const text = row.dataset.search || '';
                    const rowStatus = row.dataset.status || '';
                    const matchSearch = text.includes(keyword);
                    const matchStatus = (statusVal === 'all') || (rowStatus === statusVal);
                    row.style.display = (matchSearch && matchStatus) ? '' : 'none';
                });
            }

            searchInput?.addEventListener('input', filterRequests);
            statusFilter?.addEventListener('change', filterRequests);

            // 6. Tutup modal kafe jika klik area gelap
            const cafeModal = document.getElementById('cafeConfirmModal');
            cafeModal?.addEventListener('click', function (e) {
                if (e.target === this) closeCafeModal();
            });
        });

        function openCafeModal(type, actionUrl, cafeName) {
            const modal = document.getElementById('cafeConfirmModal');
            const form = document.getElementById('modalActionForm');
            const iconWrap = document.getElementById('modalIconWrap');
            const icon = document.getElementById('modalIcon');
            const title = document.getElementById('modalTitle');
            const message = document.getElementById('modalMessage');
            const submitBtn = document.getElementById('modalSubmitBtn');

            form.action = actionUrl;

            if (type === 'approve') {
                iconWrap.className = 'w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl bg-emerald-100 text-eco-dark';
                icon.textContent = '☕';
                title.textContent = 'Setujui Kemitraan Kafe?';
                message.innerHTML = `Setujui pengajuan dari <strong class="text-eco-dark">${cafeName}</strong> dan buatkan akun login mitra kafesecara otomatis?`;
                submitBtn.className = 'px-5 py-2.5 rounded-xl bg-eco-dark text-white text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md active:translate-y-0 cursor-pointer';
                submitBtn.textContent = 'Ya, Setujui & Buat Akun';
            } else {
                iconWrap.className = 'w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl bg-red-100 text-red-700';
                icon.textContent = '⚠️';
                title.textContent = 'Tolak Pengajuan Kafe?';
                message.innerHTML = `Anda akan menolak pengajuan kerja sama dari <strong class="text-gray-900">${cafeName}</strong>. Status akan diubah menjadi Rejected.`;
                submitBtn.className = 'px-5 py-2.5 rounded-xl bg-red-600 text-white text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-red-700 hover:shadow-md active:translate-y-0 cursor-pointer';
                submitBtn.textContent = 'Ya, Tolak Pengajuan';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCafeModal() {
            const modal = document.getElementById('cafeConfirmModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function closeAdminSuccessModal() {
            const modal = document.getElementById('adminSuccessModal');
            const box = document.getElementById('adminSuccessBox');
            if (modal && box) {
                modal.classList.remove('animate-modal-bg-in');
                modal.classList.add('animate-modal-bg-out');
                box.classList.remove('animate-modal-box-in');
                box.classList.add('animate-modal-box-out');
                setTimeout(() => modal.remove(), 220);
            }
        }
    </script>
</x-app-layout>