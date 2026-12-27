<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
                    {{ __('Riwayat Setor Sampah') }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Pantau status penjemputan, drop-off, dan estimasi Eco-Points kamu.
                </p>
            </div>
            <a href="{{ route('pickups.create') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-eco-dark hover:bg-eco-sage hover:text-eco-dark text-eco-cream text-xs font-bold transition duration-200">
                + Ajukan Setoran
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-eco-cream min-h-screen" style="background-color: #F7F5EE;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-2xl text-sm font-semibold">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-2xl text-sm font-semibold">
                    ⚠ {{ session('error') }}
                </div>
            @endif

            @php
                $totalSetoran = $pickups->count();
                $totalBerat   = $pickups->sum('estimated_weight');
                $totalSelesai = $pickups->whereIn('status', ['selesai', 'completed'])->count();
                $totalPending = $pickups->where('status', 'pending')->count();
            @endphp

            <!-- 3 Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-eco-sage/30 shadow-xs">
                    <p class="text-xs font-semibold text-gray-500">Total Setoran</p>
                    <p class="text-2xl font-heading font-extrabold text-eco-dark mt-1">{{ $totalSetoran }} <span class="text-xs font-medium text-gray-400">transaksi</span></p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-eco-sage/30 shadow-xs">
                    <p class="text-xs font-semibold text-gray-500">Total Berat Sampah</p>
                    <p class="text-2xl font-heading font-extrabold text-eco-dark mt-1">{{ number_format($totalBerat, 1) }} <span class="text-xs font-medium text-gray-400">kg</span></p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-eco-sage/30 shadow-xs">
                    <p class="text-xs font-semibold text-gray-500">Status Setoran</p>
                    <p class="text-sm font-bold text-eco-dark mt-2">
                        <span class="text-emerald-700">{{ $totalSelesai }} Selesai</span>
                        <span class="text-gray-300 mx-1.5">•</span>
                        <span class="text-amber-600">{{ $totalPending }} Pending</span>
                    </p>
                </div>
            </div>

            <!-- Daftar Riwayat dengan Tab Filter -->
            <div x-data="{ tab: 'all' }" class="bg-white overflow-hidden shadow-xs rounded-3xl border border-eco-sage/30 p-6 space-y-5">

                <!-- Filter Tab -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="tab = 'all'"
                                :class="tab === 'all' ? 'bg-eco-dark text-eco-cream' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                class="px-4 py-1.5 rounded-xl text-xs font-bold transition">
                            Semua ({{ $totalSetoran }})
                        </button>
                        <button type="button" @click="tab = 'pickup'"
                                :class="tab === 'pickup' ? 'bg-eco-dark text-eco-cream' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                class="px-4 py-1.5 rounded-xl text-xs font-bold transition">
                            🚚 Pickup Kurir
                        </button>
                        <button type="button" @click="tab = 'dropoff'"
                                :class="tab === 'dropoff' ? 'bg-eco-dark text-eco-cream' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                class="px-4 py-1.5 rounded-xl text-xs font-bold transition">
                            🏢 Drop-off Hub
                        </button>
                    </div>
                </div>

                @if($pickups->isEmpty())
                    <div class="text-center py-12 space-y-2">
                        <p class="text-gray-500 font-medium text-sm">Belum ada riwayat setor sampah.</p>
                        <p class="text-xs text-gray-400">Yuk mulai pilah sampahmu dan tukarkan jadi Eco-Points!</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($pickups as $pickup)
                            @php
                                $isDropoff = str_starts_with($pickup->address ?? '', '[DROP-OFF');
                                $typeLower = strtolower($pickup->waste_type ?? '');
                                $rate = 400;
                                if (str_contains($typeLower, 'logam')) $rate = 800;
                                elseif (str_contains($typeLower, 'plastik')) $rate = 500;
                                elseif (str_contains($typeLower, 'kaca')) $rate = 400;
                                elseif (str_contains($typeLower, 'kertas')) $rate = 300;
                                $estPoints = (int) round($pickup->estimated_weight * $rate);

                                // Bersihkan tag [DROP-OFF ...] agar alamat lebih rapi
                                $cleanAddress = preg_replace('/^\[DROP-OFF[^\]]*\]\s*/i', '', $pickup->address ?? '');
                            @endphp

                            <div x-show="tab === 'all' || (tab === 'dropoff' && {{ $isDropoff ? 'true' : 'false' }}) || (tab === 'pickup' && {{ $isDropoff ? 'false' : 'true' }})"
                                 class="p-5 border border-gray-200 rounded-2xl hover:border-eco-sage transition bg-white">
                                <div class="flex flex-wrap justify-between items-start gap-4">
                                    <div class="space-y-2 max-w-2xl">
                                        <!-- Baris Badge Metode + Tanggal -->
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold {{ $isDropoff ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                                {{ $isDropoff ? '🏢 Drop-off Hub' : '🚚 Pickup Kurir' }}
                                            </span>
                                            <span class="text-[11px] text-gray-400 font-medium">
                                                {{ $pickup->created_at ? $pickup->created_at->format('d M Y, H:i') : '-' }}
                                            </span>
                                        </div>

                                        <!-- Jenis & Berat -->
                                        <div class="font-bold text-eco-dark text-base">
                                            {{ $pickup->waste_type }}
                                            <span class="text-sm font-semibold text-gray-500">({{ number_format($pickup->estimated_weight, 1) }} kg)</span>
                                        </div>

                                        <!-- Alamat yang sudah bersih -->
                                        <div class="text-xs text-gray-600 leading-relaxed">
                                            📍 {{ $cleanAddress }}
                                        </div>

                                        @if($pickup->proposed_pickup_time)
                                            <div class="text-xs text-indigo-700 font-semibold">
                                                🕒 Jadwal baru: {{ $pickup->proposed_pickup_time->format('d M Y, H:i') }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Status + Estimasi Poin -->
                                    <div class="flex flex-col items-end gap-2">
                                        <span class="px-3.5 py-1 rounded-full text-xs font-extrabold
                                            {{ in_array($pickup->status, ['selesai', 'completed']) ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : '' }}
                                            {{ $pickup->status === 'pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                                            {{ $pickup->status === 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                                            {{ $pickup->status === 'dibatalkan' ? 'bg-rose-100 text-rose-800 border border-rose-200' : '' }}
                                            {{ $pickup->status === 'menunggu_konfirmasi_reschedule' ? 'bg-orange-100 text-orange-800 border border-orange-200' : '' }}
                                            {{ $pickup->status === 'dijadwalkan_ulang' ? 'bg-indigo-100 text-indigo-800 border border-indigo-200' : '' }}">
                                            {{ ucfirst(str_replace('_', ' ', $pickup->status)) }}
                                        </span>

                                        <span class="text-[11px] font-bold text-eco-dark bg-eco-cream px-2.5 py-1 rounded-lg border border-eco-sage/30">
                                            ⭐ {{ in_array($pickup->status, ['selesai', 'completed']) ? '+' : 'Est. +' }}{{ number_format($estPoints) }} pts
                                        </span>
                                    </div>
                                </div>

                                {{-- Kotak Konfirmasi Reschedule jika kurir mengajukan pindah jadwal --}}
                                @if($pickup->status === 'menunggu_konfirmasi_reschedule')
                                    <div class="mt-4 p-4 bg-amber-50 border border-amber-300 rounded-xl space-y-3">
                                        <div>
                                            <p class="font-bold text-amber-900 text-sm">
                                                Kurir Mengajukan Pemindahan Jadwal
                                            </p>
                                            <p class="text-xs text-amber-800 mt-1">
                                                <strong>Alasan:</strong> {{ $pickup->reschedule_reason }}
                                            </p>
                                            <p class="text-xs text-amber-800">
                                                <strong>Usulan Waktu:</strong> {{ $pickup->proposed_pickup_time ? $pickup->proposed_pickup_time->format('d M Y, H:i') : '-' }}
                                            </p>
                                            @if($pickup->reschedule_expires_at)
                                                <p class="text-[11px] text-amber-700 mt-1">
                                                    Batas konfirmasi: {{ $pickup->reschedule_expires_at->diffForHumans() }} (otomatis dibatalkan jika tidak direspons).
                                                </p>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-3 items-center">
                                            <form action="{{ route('pickups.reschedule.accept', $pickup->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream px-4 py-2 rounded-lg text-xs font-semibold transition">
                                                    Setujui Jadwal
                                                </button>
                                            </form>

                                            <form action="{{ route('pickups.reschedule.counter', $pickup->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                                @csrf
                                                <input type="date" name="proposed_date" min="{{ date('Y-m-d') }}" required
                                                    class="text-xs rounded-lg border-amber-300 focus:border-amber-500 focus:ring-amber-500">

                                                <select name="proposed_session" required
                                                        class="text-xs rounded-lg border-amber-300 focus:border-amber-500 focus:ring-amber-500">
                                                    <option value="Sesi Pagi">Sesi Pagi (08:00 - 11:00)</option>
                                                    <option value="Sesi Sore">Sesi Sore (13:30 - 16:30)</option>
                                                </select>

                                                <button type="submit"
                                                        class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                                                    Ubah Waktu Lain
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>