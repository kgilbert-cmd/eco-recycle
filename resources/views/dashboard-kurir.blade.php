<x-app-layout>
    <!-- Leaflet CSS & JS untuk Peta Rute Kurir -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <style>
        .route-pin-badge {
            background: #1B4332;
            color: #F7F5EE;
            border: 3px solid #FFFFFF;
            border-radius: 9999px;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.35);
        }
        .route-pin-hub {
            background: #B45309;
            color: #FFFFFF;
            border: 3px solid #FFFFFF;
            border-radius: 9999px;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.35);
        }
    </style>

    @php
        // 1. Ambil semua pengajuan Pickup yang masih aktif (bukan Drop-off & belum selesai)
        $rawPickups = \App\Models\Pickup::with('user')
            ->whereNotIn('status', ['completed', 'selesai', 'rejected', 'ditolak', 'cancelled'])
            ->where('address', 'not like', '[DROP-OFF%')
            ->orderBy('created_at', 'asc')
            ->get();

        // 2. Fungsi Deteksi Zona Surabaya (Barat, Pusat, Timur, Selatan, Utara)
        $detectSurabayaZone = function ($address, $lat = null, $lng = null) {
            $addr = strtolower($address ?? '');

            $zones = [
                'Surabaya Barat' => ['sambikerep', 'lakarsantri', 'benowo', 'pakal', 'tandes', 'sukomanunggal', 'asemrowo', 'lontar', 'citraland', 'darmo permai', 'pakuwon', 'graha famili', 'manukan', 'balongsari', 'wiyung utara'],
                'Surabaya Pusat' => ['tegalsari', 'genteng', 'bubutan', 'simokerto', 'tunjungan', 'embong', 'basuki rahmat', 'kedungdoro', 'kapasari', 'peneleh', 'ketabang', 'dr. soetomo', 'undaan'],
                'Surabaya Timur' => ['gubeng', 'sukolilo', 'rungkut', 'gunung anyar', 'tenggilis', 'mulyorejo', 'tambaksari', 'keputih', 'kertajaya', 'merr', 'klampis', 'manyar', 'dharmahusada', 'kenjeran selatan', 'pakuwon city'],
                'Surabaya Selatan' => ['wonokromo', 'wonocolo', 'wiyung', 'karangpilang', 'jambangan', 'gayungan', 'sawahan', 'dukuh pakis', 'ketintang', 'ahmad yani', 'jemursari', 'margorejo', 'siwalankerto', 'ngagel', 'darmo'],
                'Surabaya Utara' => ['pabean cantikan', 'semampir', 'krembangan', 'bulak', 'kenjeran', 'tanjung perak', 'ampel', 'dupaksari', 'perak', 'kapasan', 'sidotopo', 'pogot'],
            ];

            foreach ($zones as $zoneName => $keywords) {
                foreach ($keywords as $kw) {
                    if (str_contains($addr, $kw)) {
                        return $zoneName;
                    }
                }
            }

            // Fallback berdasarkan koordinat GPS Surabaya jika nama kecamatan tidak tertulis
            if ($lat && $lng) {
                if ($lng < 112.695) return 'Surabaya Barat';
                if ($lat > -7.245) return 'Surabaya Utara';
                if ($lng > 112.760) return 'Surabaya Timur';
                if ($lat < -7.295) return 'Surabaya Selatan';
                return 'Surabaya Pusat';
            }

            return 'Surabaya Pusat';
        };

        // 3. Perkaya setiap pickup dengan Zona, Sesi, dan Koordinat GPS
        $enrichedPickups = $rawPickups->map(function ($item) use ($detectSurabayaZone) {
            $notes = $item->notes ?? '';

            // Ekstrak Sesi (Pagi / Sore)
            $session = str_contains($notes, 'Sesi Sore') ? 'Sesi Sore' : 'Sesi Pagi';

            // Ekstrak Koordinat GPS dari notes: GPS:-7.275713,112.687513
            $lat = null;
            $lng = null;
            if (preg_match('/GPS:(-?\d+\.\d+),(-?\d+\.\d+)/', $notes, $matches)) {
                $lat = (float) $matches[1];
                $lng = (float) $matches[2];
            }

            $zone = $detectSurabayaZone($item->address, $lat, $lng);

            // Fallback koordinat default per zona jika data lama belum punya tag GPS
            $zoneDefaults = [
                'Surabaya Barat'   => [-7.2757, 112.6750],
                'Surabaya Pusat'   => [-7.2655, 112.7420],
                'Surabaya Timur'   => [-7.2890, 112.7820],
                'Surabaya Selatan' => [-7.3120, 112.7310],
                'Surabaya Utara'   => [-7.2280, 112.7410],
            ];
            if (!$lat || !$lng) {
                [$lat, $lng] = $zoneDefaults[$zone];
            }

            $item->detected_zone = $zone;
            $item->detected_session = $session;
            $item->lat = $lat;
            $item->lng = $lng;
            return $item;
        });

       // 4. Deteksi Otomatis Wilayah Tugas Kurir dari Nama/Email Akun yang Login
        $allZones = ['Surabaya Barat', 'Surabaya Pusat', 'Surabaya Timur', 'Surabaya Selatan', 'Surabaya Utara'];
        $kurirIdentity = strtolower((auth()->user()->name ?? '') . ' ' . (auth()->user()->email ?? ''));
        $assignedZone = null;

        foreach ($allZones as $z) {
            $keyword = strtolower(str_replace('Surabaya ', '', $z)); // barat, pusat, timur, selatan, utara
            if (str_contains($kurirIdentity, $keyword)) {
                $assignedZone = $z;
                break;
            }
        }

        // Jika kurir punya wilayah tetap (misal kurir.pusat@...), kunci ke wilayahnya!
        $selectedZone = $assignedZone ?? (in_array(request('zona'), $allZones) ? request('zona') : 'Surabaya Pusat');
        $selectedSession = in_array(request('sesi'), ['Sesi Pagi', 'Sesi Sore']) ? request('sesi') : 'Sesi Pagi';

        // Hitung jumlah antrean per zona untuk badge info
        $zoneCounts = [];
        foreach ($allZones as $z) {
            $zoneCounts[$z] = $enrichedPickups->where('detected_zone', $z)->where('detected_session', $selectedSession)->count();
        }

        // Ambil KHUSUS pesanan di zona & sesi kurir aktif ini (zona lain tidak akan masuk ke kurir ini)
        $filteredPickups = $enrichedPickups
            ->where('detected_zone', $selectedZone)
            ->where('detected_session', $selectedSession)
            ->values();

        // 5. LOGIKA TITIK START KURIR DINAMIS:
        // Awal sesi: Start dari Base Utama Eco-Recycle (Eco-Hub Surabaya Barat, Jl. Raya Lontar)
        // Setelah kurir menyelesaikan Rute #1 pada sesi ini: Emoji pickup pindah ke titik lokasi #1 tadi!
        $baseEcoRecycle = [
            'name' => 'Eco-Hub Surabaya Barat — Jl. Raya Lontar No. 128, Kec. Sambikerep',
            'lat'  => -7.2836,
            'lng'  => 112.6625,
            'is_moving' => false,
        ];

        // Jika kurir menekan tombol "Reset ke Base" saat testing, paksa mulai dari Base Eco-Hub Lontar
        $forceBase = request()->boolean('reset_base');

        $completedToday = null;
        if (!$forceBase) {
            $completedToday = \App\Models\Pickup::with('user')
                ->whereIn('status', ['selesai', 'completed'])
                ->where('address', 'not like', '[DROP-OFF%')
                // Hanya cek penjemputan yang punya koordinat GPS dari pengajuan aktif (abaikan dummy lama tanpa tag GPS)
                ->where('notes', 'like', '%GPS:%')
                ->whereDate('updated_at', today())
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get()
                ->map(function ($item) use ($detectSurabayaZone) {
                    $notes = $item->notes ?? '';
                    $session = str_contains($notes, 'Sesi Sore') ? 'Sesi Sore' : 'Sesi Pagi';
                    $lat = null;
                    $lng = null;
                    if (preg_match('/GPS:(-?\d+\.\d+),(-?\d+\.\d+)/', $notes, $matches)) {
                        $lat = (float) $matches[1];
                        $lng = (float) $matches[2];
                    }
                    $zone = $detectSurabayaZone($item->address, $lat, $lng);
                    $item->detected_zone = $zone;
                    $item->detected_session = $session;
                    $item->lat = $lat;
                    $item->lng = $lng;
                    return $item;
                })
                ->where('detected_zone', $selectedZone)
                ->where('detected_session', $selectedSession)
                ->first();
        }

        if ($completedToday) {
            $depot = [
                'name' => 'Lokasi Kurir Saat Ini (Selesai di: ' . ($completedToday->user->name ?? 'Customer') . ' — ' . $completedToday->address . ')',
                'lat'  => $completedToday->lat,
                'lng'  => $completedToday->lng,
                'is_moving' => true,
            ];
        } else {
            $depot = $baseEcoRecycle;
        }

        $tpaBenowo = ['name' => 'TPA Benowo (Titik Akhir Pemrosesan)', 'lat' => -7.2165, 'lng' => 112.6255];

        $haversine = function ($lat1, $lon1, $lat2, $lon2) {
            $earthRadius = 6371; // km
            $dLat = deg2rad($lat2 - $lat1);
            $dLon = deg2rad($lon2 - $lon1);
            $a = sin($dLat / 2) * sin($dLat / 2) +
                 cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
                 sin($dLon / 2) * sin($dLon / 2);
            return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
        };

        $unvisited = $filteredPickups->all();
        $orderedRoute = [];
        $currentLat = $depot['lat'];
        $currentLng = $depot['lng'];
        $totalDistanceKm = 0;
        $stepNumber = 1;

        while (count($unvisited) > 0) {
            $nearestIndex = null;
            $nearestDist = INF;

            foreach ($unvisited as $idx => $candidate) {
                $dist = $haversine($currentLat, $currentLng, $candidate->lat, $candidate->lng);
                if ($dist < $nearestDist) {
                    $nearestDist = $dist;
                    $nearestIndex = $idx;
                }
            }

            $nextStop = $unvisited[$nearestIndex];
            $nextStop->route_order = $stepNumber++;
            $nextStop->distance_from_prev = round($nearestDist, 2);
            $totalDistanceKm += $nearestDist;

            $orderedRoute[] = $nextStop;
            $currentLat = $nextStop->lat;
            $currentLng = $nextStop->lng;

            unset($unvisited[$nearestIndex]);
        }

        // Estimasi jarak dari titik customer terakhir menuju TPA Benowo
        $distToBenowo = count($orderedRoute) > 0
            ? round($haversine($currentLat, $currentLng, $tpaBenowo['lat'], $tpaBenowo['lng']), 1)
            : round($haversine($depot['lat'], $depot['lng'], $tpaBenowo['lat'], $tpaBenowo['lng']), 1);

        $totalWeightZone = collect($orderedRoute)->sum('estimated_weight');

        // Siapkan data JSON bersih untuk Leaflet Map
        $mapStopsJson = collect($orderedRoute)->map(function ($stop) {
            return [
                'order' => $stop->route_order,
                'name' => $stop->user->name ?? 'Warga Surabaya',
                'address' => $stop->address,
                'waste_type' => $stop->waste_type,
                'weight' => number_format($stop->estimated_weight, 1),
                'distance' => $stop->distance_from_prev,
                'lat' => $stop->lat,
                'lng' => $stop->lng,
                'gmaps_url' => "https://www.google.com/maps/dir/?api=1&destination={$stop->lat},{$stop->lng}",
            ];
        })->values();
    @endphp

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-eco-dark text-eco-cream text-[11px] font-bold uppercase tracking-wider">
                        🚚 Mitra Kurir Surabaya
                    </span>
                    <span class="text-xs text-gray-500 font-semibold">Terintegrasi TPA Benowo</span>
                </div>
                <h2 class="font-heading font-extrabold text-2xl text-eco-dark mt-1 leading-tight">
                    Dashboard Rute & Zona Penjemputan
                </h2>
            </div>

            <!-- Info Kurir Aktif -->
            <div class="flex items-center gap-3 bg-white px-4 py-2.5 rounded-2xl border border-eco-sage/40 shadow-xs">
                <div class="w-9 h-9 rounded-xl bg-eco-cream text-eco-dark flex items-center justify-center font-bold">
                    👷
                </div>
                <div class="text-xs">
                    <p class="font-bold text-eco-dark">{{ auth()->user()->name }}</p>
                    <p class="text-emerald-700 font-semibold">Armada Zona: {{ $selectedZone }} ({{ $selectedSession }})</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="pt-4 pb-14 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm font-semibold flex items-center justify-between">
                    <span>✅ {{ session('success') }}</span>
                </div>
            @endif

            <!-- 1. FILTER ZONA KURIR (5 WILAYAH SURABAYA) & SESI PENJEMPUTAN -->
            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-eco-sage/35 shadow-xs space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="font-heading font-bold text-base text-eco-dark">
                            Pilih Wilayah Tugas Kurir & Sesi Penjemputan
                        </h3>
                        <p class="text-xs text-gray-500">
                            Pesanan warga otomatis terdistribusi hanya ke kurir pada wilayah & sesi yang sesuai.
                        </p>
                    </div>

                    <!-- Switcher Sesi Pagi / Sore -->
                    <div class="inline-flex p-1 rounded-2xl bg-eco-cream border border-eco-sage/40 self-start">
                        <a href="{{ route('kurir.dashboard', ['zona' => $selectedZone, 'sesi' => 'Sesi Pagi']) }}"
                           class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $selectedSession === 'Sesi Pagi' ? 'bg-eco-dark text-eco-cream shadow-xs' : 'text-eco-dark hover:bg-white/60' }}">
                            🌅 Sesi Pagi (08:00 – 11:00)
                        </a>
                        <a href="{{ route('kurir.dashboard', ['zona' => $selectedZone, 'sesi' => 'Sesi Sore']) }}"
                           class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $selectedSession === 'Sesi Sore' ? 'bg-eco-dark text-eco-cream shadow-xs' : 'text-eco-dark hover:bg-white/60' }}">
                            🌇 Sesi Sore (13:30 – 16:30)
                        </a>
                    </div>
                </div>

                <!-- Tab 5 Zona Surabaya -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                    @foreach ($allZones as $zoneName)
                        @php
                            $isActive = $selectedZone === $zoneName;
                            $count = $zoneCounts[$zoneName] ?? 0;
                        @endphp
                        <a href="{{ route('kurir.dashboard', ['zona' => $zoneName, 'sesi' => $selectedSession]) }}"
                           class="p-3.5 rounded-2xl border-2 transition flex items-center justify-between {{ $isActive ? 'border-eco-dark bg-eco-dark text-white shadow-sm' : 'border-gray-200 bg-eco-cream/40 text-eco-dark hover:border-eco-sage' }}">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider font-bold block {{ $isActive ? 'text-eco-sage' : 'text-gray-500' }}">
                                    Wilayah
                                </span>
                                <span class="font-heading font-bold text-xs sm:text-sm">
                                    {{ str_replace('Surabaya ', 'Sby ', $zoneName) }}
                                </span>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold {{ $isActive ? 'bg-eco-sage text-eco-dark' : ($count > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-500') }}">
                                {{ $count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- 2. RINGKASAN STATISTIK ARMADA ZONA INI -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-3xl border border-eco-sage/30 shadow-xs">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block">Total Titik Jemput</span>
                    <p class="font-heading font-extrabold text-2xl text-eco-dark mt-1">
                        {{ count($orderedRoute) }} <span class="text-xs font-normal text-gray-500">Rumah</span>
                    </p>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-eco-sage/30 shadow-xs">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block">Total Muatan Zona</span>
                    <p class="font-heading font-extrabold text-2xl text-eco-dark mt-1">
                        {{ number_format($totalWeightZone, 1) }} <span class="text-xs font-normal text-gray-500">kg</span>
                    </p>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-eco-sage/30 shadow-xs">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block">Jarak Rute Jemput</span>
                    <p class="font-heading font-extrabold text-2xl text-emerald-800 mt-1">
                        {{ number_format($totalDistanceKm, 1) }} <span class="text-xs font-normal text-gray-500">km</span>
                    </p>
                </div>

                <div class="bg-eco-dark text-white p-5 rounded-3xl shadow-xs">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-eco-sage block">Tujuan Akhir Armada</span>
                    <p class="font-heading font-extrabold text-lg mt-1">TPA Benowo</p>
                    <span class="text-[11px] text-eco-cream/75">
                        {{ count($orderedRoute) > 0 ? "+{$distToBenowo} km dari titik terakhir" : 'Menunggu antrean jemput' }}
                    </span>
                </div>
            </div>

            <!-- 3. PETA TITIK LOKASI CUSTOMER & DAFTAR URUTAN RUTE TERDEKAT -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KOLOM KIRI (7 Kolom): Peta Interaktif Titik Lokasi & Garis Urutan Rute -->
                <div class="lg:col-span-7 bg-white p-5 sm:p-6 rounded-3xl border border-eco-sage/35 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-heading font-bold text-lg text-eco-dark">
                                🗺️ Peta Titik Lokasi Customer — {{ $selectedZone }}
                            </h3>
                            <p class="text-xs text-gray-500">
                                Pin bernomor menunjukkan urutan penjemputan paling efisien dari pos armada menuju TPA Benowo.
                            </p>
                        </div>
                        <div class="flex items-center gap-3 text-[11px] font-bold">
                            <span class="inline-flex items-center gap-1 text-amber-800">
                                <span class="w-3 h-3 rounded-full bg-amber-600 inline-block"></span> Pos Start
                            </span>
                            <span class="inline-flex items-center gap-1 text-eco-dark">
                                <span class="w-3 h-3 rounded-full bg-eco-dark inline-block"></span> Customer (1..N)
                            </span>
                        </div>
                    </div>

                    <!-- Container Peta -->
                    <div id="courierRouteMap" class="w-full h-[430px] rounded-2xl border border-eco-sage/50 z-10 overflow-hidden shadow-inner"></div>

                    <!-- Legenda Rute -->
                    <div class="p-3.5 rounded-2xl bg-eco-cream/70 border border-eco-sage/30 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-semibold text-eco-dark">
                            🚩 Start: <strong>{{ $depot['name'] }}</strong>
                        </span>
                        <span class="font-bold text-emerald-800">
                            🏁 Finish: TPA Benowo Surabaya Barat
                        </span>
                    </div>
                </div>

                <!-- KOLOM KANAN (5 Kolom): Daftar Urutan Tujuan Penjemputan -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-eco-sage/35 shadow-xs">
                        <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100">
                            <div>
                                <h3 class="font-heading font-bold text-lg text-eco-dark">
                                    🧭 Urutan Rute Penjemputan
                                </h3>
                                <p class="text-xs text-gray-500">
                                    Diurutkan otomatis berdasarkan jarak terdekat antar titik.
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-eco-cream text-eco-dark font-extrabold text-xs">
                                {{ $selectedSession }}
                            </span>
                        </div>

                        @if (count($orderedRoute) === 0)
                            <div class="py-12 px-4 text-center space-y-2 bg-eco-cream/40 rounded-2xl border border-dashed border-eco-sage/50">
                                <span class="text-4xl block">📭</span>
                                <p class="font-heading font-bold text-sm text-eco-dark">
                                    Belum ada jadwal penjemputan di {{ $selectedZone }}
                                </p>
                                <p class="text-xs text-gray-500 max-w-xs mx-auto">
                                    Pesanan dari wilayah lain (Barat/Pusat/Timur/Selatan/Utara) otomatis masuk ke kurir masing-masing zona.
                                </p>
                            </div>
                        @else
                            <div class="space-y-4 max-h-[540px] overflow-y-auto pr-1">
                                @foreach ($orderedRoute as $stop)
                                    <div class="p-4 rounded-2xl border-2 {{ $stop->route_order === 1 ? 'border-eco-dark bg-eco-cream/45' : 'border-gray-200 bg-white' }} space-y-3 transition hover:border-eco-sage">
                                        <!-- Header Urutan Rute -->
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-eco-dark text-eco-cream font-heading font-extrabold text-sm flex items-center justify-center shrink-0 shadow-xs">
                                                    #{{ $stop->route_order }}
                                                </div>
                                                <div>
                                                    <div class="flex items-center gap-2">
                                                        <h4 class="font-heading font-bold text-sm text-eco-dark">
                                                            {{ $stop->user->name ?? 'Warga Surabaya' }}
                                                        </h4>
                                                        @if ($stop->route_order === 1)
                                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold">
                                                                TUJUAN PERTAMA
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <p class="text-[11px] text-gray-500 font-medium">
                                                        📏 {{ $stop->distance_from_prev }} km dari {{ $stop->route_order === 1 ? ($depot['is_moving'] ? 'Posisi Kurir Saat Ini' : 'Base Eco-Recycle') : 'Titik #' . ($stop->route_order - 1) }}
                                                    </p>
                                                </div>
                                            </div>

                                            <span class="px-2.5 py-1 rounded-lg bg-eco-cream text-eco-dark font-extrabold text-xs shrink-0">
                                                {{ number_format($stop->estimated_weight, 1) }} kg
                                            </span>
                                        </div>

                                        <!-- Alamat & Jenis Sampah -->
                                        <div class="text-xs text-gray-600 space-y-1 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                            <p class="font-semibold text-eco-dark leading-snug">📍 {{ $stop->address }}</p>
                                            <p class="text-gray-500">♻️ Kategori: <strong>{{ $stop->waste_type }}</strong></p>
                                        </div>

                                        <!-- Aksi Kurir: Navigasi Maps & Form Verifikasi Timbangan Selesai -->
                                        <div class="pt-1 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2">
                                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $stop->lat }},{{ $stop->lng }}"
                                               target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white hover:bg-eco-cream border border-gray-300 text-eco-dark font-bold text-xs transition">
                                                <span>🧭 Navigasi Maps</span>
                                            </a>

                                            <form action="{{ route('kurir.pickups.complete', $stop->id) }}" method="POST" class="flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" step="0.1" min="0.1" name="actual_weight"
                                                       value="{{ number_format($stop->estimated_weight, 1, '.', '') }}"
                                                       title="Berat aktual hasil timbang (kg)"
                                                       class="w-16 rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs font-bold text-center py-1.5">
                                                <button type="submit"
                                                        onclick="return confirm('Selesaikan penjemputan #{{ $stop->route_order }} atas nama {{ $stop->user->name ?? 'Customer' }}?')"
                                                        class="px-3.5 py-2 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream font-bold text-xs transition shadow-xs">
                                                    ✓ Selesai
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Kartu Tujuan Terakhir: TPA Benowo -->
                                <div class="p-4 rounded-2xl bg-eco-dark text-white flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">🏁</span>
                                        <div>
                                            <span class="text-[10px] uppercase tracking-wider text-eco-sage font-bold block">Tujuan Akhir Armada</span>
                                            <p class="font-heading font-bold text-sm">TPA Benowo Surabaya Barat</p>
                                        </div>
                                    </div>
                                    <a href="https://www.google.com/maps/dir/?api=1&destination=-7.2165,112.6255"
                                       target="_blank" rel="noopener noreferrer"
                                       class="px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-eco-cream text-xs font-bold transition">
                                        Rute TPA &rarr;
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const depot = @json($depot);
            const stops = @json($mapStopsJson);
            const tpaBenowo = @json($tpaBenowo);

            const map = L.map('courierRouteMap').setView([depot.lat, depot.lng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const routeCoordinates = [];

            // 1. Pin Start: Pos Armada Zona
            const depotIcon = L.divIcon({
                className: '',
                html: `<div class="route-pin-hub" style="width:36px;height:36px;">🚚</div>`,
                iconSize: [36, 36],
                iconAnchor: [18, 18]
            });

            L.marker([depot.lat, depot.lng], { icon: depotIcon })
                .addTo(map)
                .bindPopup(`<strong>START ARMADA:</strong><br>${depot.name}`);

            routeCoordinates.push([depot.lat, depot.lng]);

            // 2. Pin Setiap Titik Customer Sesuai Urutan Rute (1, 2, 3...)
            stops.forEach(stop => {
                const stopIcon = L.divIcon({
                    className: '',
                    html: `<div class="route-pin-badge" style="width:36px;height:36px;">${stop.order}</div>`,
                    iconSize: [36, 36],
                    iconAnchor: [18, 18]
                });

                const popupHtml = `
                    <div style="min-width:190px;font-family:sans-serif;">
                        <div style="font-weight:800;color:#1B4332;font-size:13px;">Tujuan #${stop.order}: ${stop.name}</div>
                        <div style="font-size:11px;color:#4B5563;margin:4px 0;">${stop.address}</div>
                        <div style="font-size:11px;font-weight:700;color:#065F46;">${stop.waste_type} (${stop.weight} kg)</div>
                        <a href="${stop.gmaps_url}" target="_blank" style="display:inline-block;margin-top:6px;padding:4px 10px;background:#1B4332;color:#fff;border-radius:8px;text-decoration:none;font-size:11px;font-weight:700;">
                            🧭 Buka Google Maps
                        </a>
                    </div>
                `;

                L.marker([stop.lat, stop.lng], { icon: stopIcon })
                    .addTo(map)
                    .bindPopup(popupHtml);

                routeCoordinates.push([stop.lat, stop.lng]);
            });

            // 3. Gambarkan Garis Rute Penjemputan
            if (routeCoordinates.length > 1) {
                const polyline = L.polyline(routeCoordinates, {
                    color: '#1B4332',
                    weight: 4,
                    opacity: 0.85,
                    dashArray: '8, 8'
                }).addTo(map);

                map.fitBounds(polyline.getBounds(), { padding: [45, 45] });
            }
        });
    </script>
</x-app-layout>