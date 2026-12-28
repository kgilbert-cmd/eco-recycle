<x-app-layout>
    <div class="py-8 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-2xl text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @php
                // Pisahkan Drop-off dan Pickup
                $dropoffItems = $allPickups->filter(fn($item) => str_starts_with($item->address ?? '', '[DROP-OFF'))->values();
                $pickupItems  = $allPickups->reject(fn($item) => str_starts_with($item->address ?? '', '[DROP-OFF'))->values();

                // Fungsi deteksi otomatis ke 5 zona Surabaya (arah mata angin + nama kecamatan/area)
                $detectZone = function ($address) {
                    $addr = strtolower($address ?? '');

                    $map = [
                        'Surabaya Barat' => [
                            'barat', 'lakarsantri', 'citraland', 'sambikerep', 'benowo', 'pakal',
                            'tandes', 'sukomanunggal', 'asemrowo', 'pakuwon', 'lontar', 'wiyung', 'manukan',
                        ],
                        'Surabaya Timur' => [
                            'timur', 'sukolilo', 'rungkut', 'tenggilis', 'gunung anyar', 'mulyorejo',
                            'gubeng', 'merr', 'keputih', 'manyar', 'klampis', 'nginden', 'pantai mentari',
                        ],
                        'Surabaya Selatan' => [
                            'selatan', 'wonokromo', 'wonocolo', 'gayungan', 'jambangan', 'karangpilang',
                            'sawahan', 'dukuh pakis', 'ketintang', 'ahmad yani', 'darmo', 'ngagel', 'jemursari',
                        ],
                        'Surabaya Utara' => [
                            'utara', 'kenjeran', 'bulak', 'semampir', 'pabean', 'krembangan',
                            'perak', 'tanjung perak', 'kapasan', 'sidotopo', 'ampel',
                        ],
                        'Surabaya Pusat' => [
                            'pusat', 'tegalsari', 'simokerto', 'genteng', 'bubutan',
                            'tunjungan', 'embong', 'basuki rahmat', 'pemuda', 'diponegoro',
                        ],
                    ];

                    foreach ($map as $zone => $keywords) {
                        foreach ($keywords as $kw) {
                            if (str_contains($addr, $kw)) {
                                return $zone;
                            }
                        }
                    }

                    // Fallback jika alamat benar-benar tidak dikenali, masuk ke Surabaya Pusat
                    return 'Surabaya Pusat';
                };

                // Bagi Pickup ke 5 Wilayah Kurir Surabaya (tanpa tab "Lainnya")
                $kurirZones = [
                    'Surabaya Pusat'   => $pickupItems->filter(fn($p) => $detectZone($p->address) === 'Surabaya Pusat'),
                    'Surabaya Timur'   => $pickupItems->filter(fn($p) => $detectZone($p->address) === 'Surabaya Timur'),
                    'Surabaya Barat'   => $pickupItems->filter(fn($p) => $detectZone($p->address) === 'Surabaya Barat'),
                    'Surabaya Selatan' => $pickupItems->filter(fn($p) => $detectZone($p->address) === 'Surabaya Selatan'),
                    'Surabaya Utara'   => $pickupItems->filter(fn($p) => $detectZone($p->address) === 'Surabaya Utara'),
                ];
            @endphp

            <div x-data="{ mainTab: 'all', kurirTab: 'Surabaya Pusat' }"
                 class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs space-y-5">

                <!-- Header & Search/Filter -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-eco-dark">
                            📋 Daftar Lengkap Permintaan Customer
                        </h2>
                        <p class="text-xs text-gray-500">
                            Pantau detail warga, kategori sampah, berat, rute kurir, dan ubah status (Admin Override).
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <input type="text" id="adminSearchInput" placeholder="Cari nama warga / alamat..."
                               class="rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs py-2 px-3.5 w-56">

                        <select id="adminStatusFilter"
                                class="rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs py-2 px-3 font-semibold text-eco-dark">
                            <option value="all">Semua Status</option>
                            <option value="pending">Pending / Diproses</option>
                            <option value="menunggu_konfirmasi_reschedule">Menunggu Konfirmasi</option>
                            <option value="dijadwalkan_ulang">Dijadwalkan Ulang</option>
                            <option value="selesai">Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                        @include('admin.dropoff-modal')
                    </div>
                </div>

                @php
                    $customers = \App\Models\User::orderBy('name')->get();
                @endphp

                <!-- Navigasi 2 Tab Utama: Pickup vs Drop-off -->
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="mainTab = 'all'"
                            :class="mainTab === 'all' ? 'bg-eco-dark text-eco-cream' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-5 py-2.5 rounded-xl font-bold text-xs transition">
                        📋 Semua Setoran ({{ $allPickups->count() }})
                    </button>
                    <button type="button" @click="mainTab = 'pickup'"
                            :class="mainTab === 'pickup' ? 'bg-eco-dark text-eco-cream' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-5 py-2.5 rounded-xl font-bold text-xs transition">
                        🚚 Pickup Kurir ({{ $pickupItems->count() }})
                    </button>
                    <button type="button" @click="mainTab = 'dropoff'"
                            :class="mainTab === 'dropoff' ? 'bg-eco-dark text-eco-cream' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-5 py-2.5 rounded-xl font-bold text-xs transition">
                        🏢 Drop-off Hub ({{ $dropoffItems->count() }})
                    </button>
                </div>

                <!-- ================= TAB 0: SEMUA SETORAN ================= -->
                <div x-show="mainTab === 'all'" class="overflow-x-auto rounded-xl border border-gray-100" style="max-height: 520px; overflow-y: auto;">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-white shadow-sm" style="position: sticky; top: 0; z-index: 10;">
                            <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                <th class="py-3 px-3">Tanggal</th>
                                <th class="py-3 px-3">Customer</th>
                                <th class="py-3 px-3">Metode & Lokasi</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3 text-right">Berat</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-3 text-center">Ubah Status (Override)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($allPickups as $item)
                                @php
                                    $isDone = in_array($item->status, ['selesai', 'completed']);
                                    $isDropoff = str_starts_with($item->address ?? '', '[DROP-OFF');
                                    $isGuest = $item->notes && preg_match('/\|\s*Tamu:\s*([^|]+)/', $item->notes, $guestMatch);
                                    $displayName = $isGuest ? trim($guestMatch[1]) : ($item->user->name ?? 'Warga');
                                    $displaySub = $isGuest ? 'Tamu (Belum Terdaftar)' : ($item->user->email ?? '-');
                                @endphp

                                <tr class="hover:bg-eco-cream/40 transition request-row"
                                    data-status="{{ $isDone ? 'selesai' : (in_array($item->status, ['dibatalkan']) ? 'dibatalkan' : ($item->status === 'menunggu_konfirmasi_reschedule' ? 'menunggu_konfirmasi_reschedule' : ($item->status === 'dijadwalkan_ulang' ? 'dijadwalkan_ulang' : 'pending'))) }}"
                                    data-search="{{ strtolower(($displayName ?? '') . ' ' . $item->address . ' ' . $item->waste_type) }}">
                                    <td class="py-3.5 px-3 whitespace-nowrap text-gray-500 font-medium">
                                        {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <p class="font-bold text-eco-dark">{{ $displayName ?? 'Warga Surabaya' }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $displaySub }}</p>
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
                                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px]">
                                                ✓ Selesai
                                            </span>
                                            @if ($item->is_late_completion)
                                                <p class="text-[10px] text-red-600 font-bold mt-1 whitespace-normal max-w-[180px] mx-auto">
                                                    ⚠ Telat Konfirmasi: {{ $item->late_completion_reason }}
                                                </p>
                                            @endif
                                        @elseif ($item->status === 'menunggu_konfirmasi_reschedule')
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-extrabold text-[11px]">
                                                📅 Menunggu Konfirmasi Reschedule
                                            </span>
                                        @elseif ($item->status === 'dijadwalkan_ulang')
                                            <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 font-extrabold text-[11px]">
                                                🔄 Dijadwalkan Ulang
                                            </span>
                                        @elseif (in_array($item->status, ['dibatalkan', 'cancelled', 'ditolak', 'rejected']))
                                            <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 font-extrabold text-[11px]">
                                                ❌ Dibatalkan
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[11px]">
                                                ⏳ {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                        <form action="{{ route('admin.pickups.update-status', $item->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="rounded-lg border-gray-300 text-[11px] py-1 px-2 focus:border-eco-dark focus:ring-eco-dark">
                                                <option value="pending" @selected($item->status === 'pending')>Pending</option>
                                                <option value="diproses" @selected($item->status === 'diproses')>{{ $isDropoff ? 'Diterima' : 'Diproses' }}</option>
                                                <option value="selesai" @selected($isDone)>Selesai</option>
                                                <option value="dibatalkan" @selected($item->status === 'dibatalkan')>Dibatalkan</option>
                                            </select>
                                            <button type="submit" class="px-2.5 py-1 bg-eco-dark hover:bg-emerald-900 text-eco-cream rounded-lg text-[11px] font-bold transition">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-gray-400">
                                        Belum ada data permintaan setor sampah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- ================= TAB 1: PICKUP (5 KURIR) ================= -->
                <div x-show="mainTab === 'pickup'" class="space-y-4">
                    <!-- 5 Sub-tab Wilayah Kurir -->
                    <div class="flex flex-wrap gap-2">
                        @foreach ($kurirZones as $zoneName => $zoneItems)
                            @php
                                $doneCount = $zoneItems->whereIn('status', ['selesai', 'completed'])->count();
                                $totalCount = $zoneItems->count();
                            @endphp
                            <button type="button" @click="kurirTab = '{{ $zoneName }}'"
                                    :class="kurirTab === '{{ $zoneName }}' ? 'border-eco-dark bg-emerald-50 text-eco-dark' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
                                    class="px-3.5 py-2 rounded-xl border text-xs font-bold transition flex items-center gap-2">
                                <span>{{ $zoneName }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] {{ $totalCount > 0 && $doneCount === $totalCount ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                                    {{ $doneCount }}/{{ $totalCount }} Selesai
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Tabel per Kurir -->
                    @foreach ($kurirZones as $zoneName => $zoneItems)
                        <div x-show="kurirTab === '{{ $zoneName }}'" class="overflow-x-auto rounded-xl border border-gray-100" style="max-height: 520px; overflow-y: auto;">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-white shadow-sm" style="position: sticky; top: 0; z-index: 10;">
                                    <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                        <th class="py-3 px-3">Tanggal</th>
                                        <th class="py-3 px-3">Customer</th>
                                        <th class="py-3 px-3">Lokasi</th>
                                        <th class="py-3 px-3">Kategori</th>
                                        <th class="py-3 px-3 text-right">Berat</th>
                                        <th class="py-3 px-3 text-center">Status</th>
                                        <th class="py-3 px-3 text-center">Ubah Status (Override)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs">
                                    @forelse ($zoneItems as $item)
                                        @php
                                            $isDone = in_array($item->status, ['selesai', 'completed']);
                                        @endphp
                                        <tr class="hover:bg-eco-cream/40 transition request-row"
                                            data-status="{{ $isDone ? 'selesai' : (in_array($item->status, ['dibatalkan']) ? 'dibatalkan' : ($item->status === 'menunggu_konfirmasi_reschedule' ? 'menunggu_konfirmasi_reschedule' : ($item->status === 'dijadwalkan_ulang' ? 'dijadwalkan_ulang' : 'pending'))) }}"
                                            data-search="{{ strtolower(($item->user->name ?? '') . ' ' . $item->address . ' ' . $item->waste_type) }}">
                                            <td class="py-3.5 px-3 whitespace-nowrap text-gray-500 font-medium">
                                                {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                                            </td>
                                            <td class="py-3.5 px-3">
                                                <p class="font-bold text-eco-dark">{{ $item->user->name ?? 'Warga Surabaya' }}</p>
                                                <p class="text-[11px] text-gray-400">{{ $item->user->email ?? '' }}</p>
                                            </td>
                                            <td class="py-3.5 px-3 max-w-xs">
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
                                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px]">
                                                        ✓ Selesai
                                                    </span>
                                                    @if ($item->is_late_completion)
                                                        <p class="text-[10px] text-red-600 font-bold mt-1 whitespace-normal max-w-[180px] mx-auto">
                                                            ⚠ Telat Konfirmasi: {{ $item->late_completion_reason }}
                                                        </p>
                                                    @endif
                                                @elseif ($item->status === 'menunggu_konfirmasi_reschedule')
                                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-extrabold text-[11px]">
                                                        📅 Menunggu Konfirmasi Reschedule
                                                    </span>
                                                @elseif ($item->status === 'dijadwalkan_ulang')
                                                    <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 font-extrabold text-[11px]">
                                                        🔄 Dijadwalkan Ulang
                                                    </span>
                                                @elseif (in_array($item->status, ['dibatalkan', 'cancelled', 'ditolak', 'rejected']))
                                                    <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 font-extrabold text-[11px]">
                                                        ❌ Dibatalkan
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[11px]">
                                                        ⏳ {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                                <form action="{{ route('admin.pickups.update-status', $item->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="rounded-lg border-gray-300 text-[11px] py-1 px-2 focus:border-eco-dark focus:ring-eco-dark">
                                                        <option value="pending" @selected($item->status === 'pending')>Pending</option>
                                                        <option value="diproses" @selected($item->status === 'diproses')>Diproses</option>
                                                        <option value="selesai" @selected($isDone)>Selesai</option>
                                                        <option value="dibatalkan" @selected($item->status === 'dibatalkan')>Dibatalkan</option>
                                                    </select>
                                                    <button type="submit" class="px-2.5 py-1 bg-eco-dark hover:bg-emerald-900 text-eco-cream rounded-lg text-[11px] font-bold transition">
                                                        Simpan
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="py-10 text-center text-gray-400">
                                                Belum ada permintaan pickup di wilayah {{ $zoneName }}.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>

                <!-- ================= TAB 2: DROP-OFF HUB ================= -->
                <div x-show="mainTab === 'dropoff'" class="overflow-x-auto rounded-xl border border-gray-100" style="max-height: 520px; overflow-y: auto;">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-white shadow-sm" style="position: sticky; top: 0; z-index: 10;">
                            <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                <th class="py-3 px-3">Tanggal</th>
                                <th class="py-3 px-3">Customer</th>
                                <th class="py-3 px-3">Lokasi Hub</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3 text-right">Berat</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-3 text-center">Terima / Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($dropoffItems as $item)
                                @php
                                    $isDone = in_array($item->status, ['selesai', 'completed']);
                                    $isGuest = $item->notes && preg_match('/\|\s*Tamu:\s*([^|]+)/', $item->notes, $guestMatch);
                                    $displayName = $isGuest ? trim($guestMatch[1]) : ($item->user->name ?? 'Warga Surabaya');
                                    $displaySub = $isGuest ? 'Tamu (Belum Terdaftar)' : ($item->user->email ?? '');
                                @endphp
                                <tr class="hover:bg-eco-cream/40 transition request-row"
                                    data-status="{{ $isDone ? 'selesai' : (in_array($item->status, ['dibatalkan']) ? 'dibatalkan' : ($item->status === 'menunggu_konfirmasi_reschedule' ? 'menunggu_konfirmasi_reschedule' : ($item->status === 'dijadwalkan_ulang' ? 'dijadwalkan_ulang' : 'pending'))) }}"
                                    data-search="{{ strtolower($displayName . ' ' . $item->address . ' ' . $item->waste_type) }}">
                                    <td class="py-3.5 px-3 whitespace-nowrap text-gray-500 font-medium">
                                        {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <p class="font-bold text-eco-dark">{{ $displayName }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $displaySub }}</p>
                                    </td>
                                    <td class="py-3.5 px-3 max-w-xs">
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-extrabold mb-1 bg-amber-100 text-amber-800">
                                            🏢 Drop-off Hub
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
                                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px]">
                                                ✓ Selesai
                                            </span>
                                        @elseif ($item->status === 'menunggu_konfirmasi_reschedule')
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 font-extrabold text-[11px]">
                                                📅 Menunggu Konfirmasi Reschedule
                                            </span>
                                        @elseif ($item->status === 'dijadwalkan_ulang')
                                            <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 font-extrabold text-[11px]">
                                                🔄 Dijadwalkan Ulang
                                            </span>
                                        @elseif (in_array($item->status, ['dibatalkan', 'cancelled', 'ditolak', 'rejected']))
                                            <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 font-extrabold text-[11px]">
                                                ❌ Dibatalkan
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[11px]">
                                                ⏳ {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                        <form action="{{ route('admin.pickups.update-status', $item->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="rounded-lg border-gray-300 text-[11px] py-1 px-2 focus:border-eco-dark focus:ring-eco-dark">
                                                <option value="pending" @selected($item->status === 'pending')>Pending</option>
                                                <option value="diproses" @selected($item->status === 'diproses')>Diterima</option>
                                                <option value="selesai" @selected($isDone)>Selesai</option>
                                                <option value="dibatalkan" @selected($item->status === 'dibatalkan')>Dibatalkan</option>
                                            </select>
                                            <button type="submit" class="px-2.5 py-1 bg-eco-dark hover:bg-emerald-900 text-eco-cream rounded-lg text-[11px] font-bold transition">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-gray-400">
                                        Belum ada data permintaan drop-off.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('adminSearchInput');
        const statusFilter = document.getElementById('adminStatusFilter');

        function filterRequests() {
            const keyword = (searchInput?.value || '').toLowerCase();
            const status = statusFilter?.value || 'all';

            document.querySelectorAll('.request-row').forEach(row => {
                const matchText = (row.dataset.search || '').includes(keyword);
                const matchStatus = status === 'all' || row.dataset.status === status;
                row.style.display = (matchText && matchStatus) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', filterRequests);
        statusFilter?.addEventListener('change', filterRequests);
    </script>
</x-app-layout>