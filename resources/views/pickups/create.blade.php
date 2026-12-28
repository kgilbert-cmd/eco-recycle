<x-app-layout>
    <!-- Leaflet CSS & JS untuk Peta Interaktif -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    @php
        // Cek apakah user masih memiliki pengajuan Pickup yang belum selesai
        $activePickup = \App\Models\Pickup::where('user_id', auth()->id())
            ->whereNotIn('status', ['completed', 'selesai', 'rejected', 'ditolak', 'cancelled'])
            ->where('address', 'not like', '[DROP-OFF%')
            ->latest()
            ->first();

        $hasActivePickup = !is_null($activePickup);
    @endphp

    <div class="pt-8 pb-12 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Baris Navigasi Atas: Sejajar dengan lebar form -->
            <div class="flex items-center justify-between gap-3 mb-4">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-stone-100 border border-stone-200 text-eco-dark text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Dashboard
                </a>

                <a href="{{ route('pickups.index') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-[#2E5339] hover:text-white border border-stone-200 text-[#2E5339] text-xs font-bold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Riwayat Setoran
                </a>
            </div>

            <!-- Banner Judul Halaman -->
            <div class="mb-5 p-6 sm:p-7 rounded-3xl bg-[#2E5339] text-[#F3EDE0] border border-[#2E5339]">
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl tracking-tight">
                    Form Pengajuan Setor Sampah
                </h1>
                <p class="text-xs sm:text-sm text-[#F3EDE0]/80 mt-1.5">
                    Penjemputan wilayah Surabaya &amp; Drop-off Surabaya Barat terintegrasi TPA Benowo.
                </p>
            </div>


            @if ($errors->any())
                <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm">
                    <p class="font-bold mb-1">Periksa kembali isian form Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- BANNER PERINGATAN JIKA MASIH ADA PENJEMPUTAN AKTIF -->
            @if ($hasActivePickup)
                <div class="mb-4 p-5 bg-amber-50 border-2 border-amber-300 text-amber-950 rounded-3xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <span class="text-2xl mt-0.5">🔒</span>
                        <div class="text-xs sm:text-sm space-y-1">
                            <p class="font-heading font-bold text-base text-amber-950">
                                Kuota Pickup Kurir Anda Sedang Aktif ({{ number_format($activePickup->estimated_weight, 1) }} kg)
                            </p>
                            <p class="text-amber-900 leading-relaxed">
                                Untuk menjaga kapasitas armada kurir (maks. 20 kg/rumah), Anda hanya dapat mengajukan <strong>1 permintaan Pickup dalam satu waktu</strong>. Pengajuan Pickup baru dapat dibuat setelah penjemputan saat ini (Status: <span class="uppercase font-bold underline">{{ $activePickup->status }}</span>) selesai diverifikasi kurir.
                            </p>
                            <p class="text-amber-800 font-medium pt-1">
                                💡 Ingin tetap setor sekarang? Gunakan metode <strong>Drop-off ke Eco-Hub Surabaya Barat</strong> di bawah ini (kapasitas hingga 100 kg).
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('pickups.index') }}" class="shrink-0 text-center px-4 py-2.5 rounded-xl bg-amber-900 hover:bg-amber-950 text-white font-bold text-xs transition">
                        Cek Status Jemputan &rarr;
                    </a>
                </div>
            @endif

            <div class="bg-white px-6 pb-6 pt-5 sm:px-8 sm:pb-8 sm:pt-6 rounded-3xl shadow-sm border border-eco-sage/30">
                <form action="{{ route('pickups.store') }}" method="POST" class="space-y-7" id="setorForm">
                    @csrf

                    <input type="hidden" name="address" id="final_address" value="{{ $hasActivePickup ? '[DROP-OFF SURABAYA BARAT] Eco-Hub Surabaya Barat — Jl. Raya Lontar No. 128, Kec. Sambikerep, Surabaya Barat (Akses TPA Benowo)' : old('address', auth()->user()->address) }}">
                    <input type="hidden" name="waste_type" id="final_waste_type">
                    <input type="hidden" name="estimated_weight" id="final_estimated_weight">
                    <input type="hidden" name="notes" id="final_notes">

                    <input type="hidden" name="lat" id="lat" value="-7.275713">
                    <input type="hidden" name="lng" id="lng" value="112.687513">

                    <!-- 1. METODE PENYETORAN (SAMPING-SAMPINGAN 2 KOLOM) -->
                    <div class="!mt-0">
                        <label class="block font-heading text-base font-bold text-eco-dark mb-2">
                            1. Pilih Metode Penyetoran <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <button type="button" id="btnPickup"
                                @if($hasActivePickup) disabled title="Selesaikan penjemputan aktif Anda terlebih dahulu" @else onclick="setMethod('pickup')" @endif
                                class="p-3 sm:p-4 rounded-xl border-2 text-left transition flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-3 {{ $hasActivePickup ? 'border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed opacity-70' : 'border-eco-dark bg-eco-dark text-white' }}">
                                <span class="text-xl sm:text-2xl">{{ $hasActivePickup ? '🔒' : '🚚' }}</span>
                                <div>
                                    <div class="font-bold text-xs sm:text-sm">Pickup (Dijemput)</div>
                                    <div class="subtitle text-[11px] sm:text-xs {{ $hasActivePickup ? 'text-gray-400' : 'text-white/80' }}">
                                        {{ $hasActivePickup ? 'Terkunci (Masih ada pesanan aktif)' : 'Min. 7 kg – Maks. 20 kg' }}
                                    </div>
                                </div>
                            </button>

                            <button type="button" id="btnDropoff" onclick="setMethod('dropoff')"
                                class="p-3 sm:p-4 rounded-xl border-2 text-left transition flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-3 {{ $hasActivePickup ? 'border-eco-dark bg-eco-dark text-white' : 'border-gray-200 bg-white text-eco-dark hover:border-eco-sage' }}">
                                <span class="text-xl sm:text-2xl">📍</span>
                                <div>
                                    <div class="font-bold text-xs sm:text-sm">Drop-off (Antar Sendiri)</div>
                                    <div class="subtitle text-[11px] sm:text-xs {{ $hasActivePickup ? 'text-white/80' : 'text-gray-500' }}">Tanpa minimal – Maks. 100 kg</div>
                                </div>
                            </button>
                        </div>

                        <!-- PANEL PICKUP: PETA INTERAKTIF SURABAYA & SESI JAM -->
                        <div id="pickupMapSection" class="{{ $hasActivePickup ? 'hidden' : '' }} p-4 rounded-2xl bg-eco-cream/60 border border-eco-sage/40 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div>
                                    <p class="text-xs font-bold text-eco-dark uppercase tracking-wider">🗺️ Alamat & Titik Penjemputan Surabaya</p>
                                    <p class="text-[11px] text-gray-600">Ketik alamat pada kolom di bawah atau geser pin di peta (syarat Pickup <strong>7 – 20 kg</strong>).</p>
                                </div>
                            </div>

                            <!-- Input Alamat & Pencarian Peta Utama (Satu-satunya Kolom Alamat) -->
                            <div class="space-y-1">
                                <div class="flex gap-2">
                                    <input type="text" id="mapSearchInput"
                                        value="{{ old('address', auth()->user()->address) }}"
                                        oninput="handleManualAddressInput()"
                                        placeholder="Ketik alamat penjemputan di Surabaya (contoh: Jl. Taman Darmo Permai Utara 3 No. 9)..."
                                        class="flex-1 rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs sm:text-sm"
                                        onkeydown="if(event.key==='Enter'){event.preventDefault(); searchSurabayaLocation();}">
                                    <button type="button" onclick="searchSurabayaLocation()" class="px-4 py-2 rounded-xl bg-white hover:bg-gray-50 border border-gray-300 text-eco-dark font-bold text-xs transition shrink-0">
                                        🔍 Cari
                                    </button>
                                </div>
                                <div class="flex items-center justify-between text-[11px] px-1">
                                    <span id="geocodingSpinner" class="hidden text-emerald-700 font-semibold animate-pulse">
                                        🔄 Menyesuaikan pin peta ke alamat...
                                    </span>
                                    <span id="syncStatusBadge" class="hidden text-emerald-700 font-bold">
                                        ✓ Titik peta sudah disesuaikan
                                    </span>
                                </div>
                            </div>

                            <!-- Container Peta Interaktif -->
                            <div id="surabayaMap" class="w-full h-60 rounded-2xl border border-eco-sage/50 z-10 overflow-hidden shadow-inner"></div>

                            <!-- Pilihan Sesi Jam & Info Koordinat -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-white p-3.5 rounded-xl border border-eco-sage/30 items-center">
                                <div>
                                    <label for="pickup_session" class="block text-[11px] font-bold text-eco-dark uppercase tracking-wider mb-1">
                                        Pilih Sesi Penjemputan:
                                    </label>
                                    <select id="pickup_session" class="block w-full rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs font-semibold">
                                        <option value="Sesi Pagi (08:00 - 11:00 WIB)">🌅 Sesi Pagi (08:00 – 11:00 WIB)</option>
                                        <option value="Sesi Sore (13:30 - 16:30 WIB)">🌇 Sesi Sore (13:30 – 16:30 WIB)</option>
                                    </select>
                                </div>

                                <div class="flex flex-col justify-between text-xs sm:text-right space-y-1">
                                    <span class="text-[11px] text-gray-500">Koordinat Pin: <strong id="coordDisplay" class="font-mono text-eco-dark">-7.275713, 112.687513</strong></span>
                                    <a id="googleMapsPreviewLink" href="https://maps.google.com/?q=-7.275713,112.687513" target="_blank" rel="noopener noreferrer"
                                       class="font-bold text-emerald-700 hover:underline">
                                        ↗️ Cek Titik di Google Maps
                                    </a>
                                </div>
                            </div>

                            <!-- 👇👇👇 TEMPEL DI SINI (Tanggal Mulai & Penjemputan Rutin) 👇👇👇 -->
                            <div class="mt-4">
                                <label for="pickup_date" class="block text-[11px] font-bold text-eco-dark uppercase tracking-wider mb-1">
                                    Tanggal Penjemputan <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="pickup_date" name="pickup_date"
                                       value="{{ old('pickup_date', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}" required
                                       class="w-full rounded-xl border-gray-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                            </div>

                            <!-- Checkbox Rutin -->
                            <div class="mt-3 p-4 rounded-xl border border-emerald-200 bg-emerald-50/50">
                                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="checkbox" id="is_recurring" name="is_recurring" value="1"
                                           {{ old('is_recurring') ? 'checked' : '' }}
                                           onchange="document.getElementById('recurring-options').classList.toggle('hidden', !this.checked)"
                                           class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-600">
                                    <span class="text-sm font-semibold text-gray-800">Jadikan penjemputan rutin</span>
                                </label>
                                <p class="text-xs text-gray-500 mt-1 ml-6">Kurir akan otomatis menjemput sesuai jadwal tanpa perlu isi form ulang.</p>

                                <!-- Pilihan Hari (muncul hanya jika dicentang) -->
                                <div id="recurring-options" class="mt-3 ml-6 {{ old('is_recurring') ? '' : 'hidden' }}">
                                    <p class="text-xs font-semibold text-gray-700 mb-2">Pilih jadwal pengulangan:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <label class="cursor-pointer">
                                            <input type="checkbox" id="every_day" name="recurring_mode" value="daily"
                                                   class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-600"
                                                   onchange="if(this.checked){ document.querySelectorAll('.day-cb').forEach(c => c.checked = false); }">
                                            <span class="text-xs font-medium text-gray-800 ml-1">Setiap Hari</span>
                                        </label>
                                    </div>

                                    <div class="flex flex-wrap gap-2 mt-2">
                                        @foreach ([1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'] as $num => $dayName)
                                            <label class="cursor-pointer flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-white border border-gray-200 hover:border-emerald-400">
                                                <input type="checkbox" name="recurring_days[]" value="{{ $num }}"
                                                       class="day-cb rounded border-gray-300 text-emerald-600 focus:ring-emerald-600"
                                                       onchange="if(this.checked){ document.getElementById('every_day').checked = false; }">
                                                <span class="text-xs text-gray-700">{{ $dayName }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <p class="text-[11px] text-gray-500 mt-1.5">* Jika tidak ada hari yang dicentang, otomatis dianggap <strong>Setiap Hari</strong>.</p>
                                </div>
                            </div>
                        </div>

                        <!-- PANEL DROP-OFF: TITIK TUNGGAL SURABAYA BARAT -->
                        <div id="dropoffLocationBox" class="{{ $hasActivePickup ? '' : 'hidden' }} p-4 rounded-2xl bg-eco-cream/80 border border-eco-sage/50 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-eco-dark uppercase tracking-wider">
                                    📍 Titik Resmi Drop-off Surabaya Barat
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                    Bebas Minimal (0.1 – 100 kg)
                                </span>
                            </div>

                            <div class="bg-white p-4 rounded-xl border border-eco-sage/40 space-y-2.5">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                    <div>
                                        <h4 class="font-heading font-bold text-sm text-eco-dark">
                                            Eco-Hub Surabaya Barat (CitraLand – Jl. Raya Lontar)
                                        </h4>
                                        <p class="text-xs text-gray-600 mt-0.5">
                                            Jl. Raya Lontar No. 128, Kec. Sambikerep, Surabaya Barat (Jalur Utama Menuju TPA Benowo)
                                        </p>
                                    </div>
                                    <a href="https://maps.google.com/?q=-7.2836,112.6625" target="_blank" rel="noopener noreferrer"
                                       class="shrink-0 inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-eco-cream hover:bg-eco-sage/30 text-eco-dark font-bold text-xs border border-eco-sage/40 transition">
                                        🗺️ Buka di Google Maps
                                    </a>
                                </div>

                                <div class="pt-2 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div class="flex items-start gap-2">
                                        <span>🕒</span>
                                        <div>
                                            <span class="font-bold text-eco-dark block">Jam Buka & Tutup:</span>
                                            <span class="text-emerald-700 font-semibold">07:00 – 17:00 WIB</span>
                                            <span class="text-gray-500 block">Senin – Sabtu (Minggu Tutup)</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2">
                                        <span>🚛</span>
                                        <div>
                                            <span class="font-bold text-eco-dark block">Alur Pemrosesan Akhir:</span>
                                            <span class="text-gray-600">Penimbangan langsung di tempat & dikirim terpadu ke <strong>TPA Benowo</strong>.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. DAFTAR JENIS SAMPAH (MULTI-ITEM) -->
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-1">
                            <label class="block font-heading text-base font-bold text-eco-dark">
                                2. Daftar Sampah yang Akan Disetor <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-eco-cream text-eco-dark border border-eco-sage/40 self-start">
                                Ketentuan Berat: <span id="weight_rule_badge">{{ $hasActivePickup ? 'Bebas Minimal – Maks. 100 kg' : 'Min. 7 kg – Maks. 20 kg' }}</span>
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mb-4">Pastikan sampah kering dan terpilah. Klik tombol <strong>+ Tambah Jenis Sampah</strong> jika menyetor lebih dari satu kategori.</p>

                        <!-- Info Ringkas Tarif Poin -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-5">
                            <div class="p-3 rounded-xl bg-eco-cream/50 border border-eco-sage/30 text-xs">
                                <div class="font-bold text-eco-dark">🧴 Plastik</div>
                                <div class="text-gray-500 mt-0.5">~500 Pts/kg</div>
                            </div>
                            <div class="p-3 rounded-xl bg-eco-cream/50 border border-eco-sage/30 text-xs">
                                <div class="font-bold text-eco-dark">📦 Kertas & Kardus</div>
                                <div class="text-gray-500 mt-0.5">~300 Pts/kg</div>
                            </div>
                            <div class="p-3 rounded-xl bg-eco-cream/50 border border-eco-sage/30 text-xs">
                                <div class="font-bold text-eco-dark">🥫 Logam / Kaleng</div>
                                <div class="text-gray-500 mt-0.5">~800 Pts/kg</div>
                            </div>
                            <div class="p-3 rounded-xl bg-eco-cream/50 border border-eco-sage/30 text-xs">
                                <div class="font-bold text-eco-dark">🍾 Kaca / Botol</div>
                                <div class="text-gray-500 mt-0.5">~400 Pts/kg</div>
                            </div>
                        </div>

                        <!-- Container Baris Dinamis Jenis Sampah -->
                        <div id="wasteItemsContainer" class="space-y-3">
                            <div class="waste-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-4 rounded-2xl border border-gray-200 bg-gray-50/60 items-end">
                                <div class="sm:col-span-6">
                                    <label class="block text-xs font-bold text-eco-dark mb-1">Kategori Sampah</label>
                                    <select class="item-type block w-full rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-sm font-medium" onchange="recalculateAll()" required>
                                        <option value="Plastik" data-rate="500">🧴 Plastik (Botol, Gelas, Kemasan)</option>
                                        <option value="Kertas" data-rate="300">📦 Kertas & Kardus (Dus, Koran, HVS)</option>
                                        <option value="Logam" data-rate="800">🥫 Logam / Kaleng Aluminium</option>
                                        <option value="Kaca" data-rate="400">🍾 Kaca / Botol Kaca Utuh</option>
                                    </select>
                                </div>

                                <div class="sm:col-span-4">
                                    <label class="block text-xs font-bold text-eco-dark mb-1">Perkiraan Berat (kg)</label>
                                    <input type="number" step="0.1" min="0.1" class="item-weight block w-full rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-sm font-semibold" placeholder="Contoh: 3.5" oninput="recalculateAll()" required>
                                </div>

                                <div class="sm:col-span-2 flex justify-end">
                                    <button type="button" onclick="removeWasteRow(this)" class="btn-remove hidden w-full sm:w-auto px-3 py-2.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition" title="Hapus baris">
                                        🗑️ Hapus
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Tambah Jenis Sampah -->
                        <div class="mt-3">
                            <button type="button" onclick="addWasteRow()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border-2 border-dashed border-eco-dark/40 hover:border-eco-dark bg-eco-cream/40 hover:bg-eco-cream text-eco-dark font-bold text-xs transition">
                                <span>➕ Tambah Jenis Sampah Lainnya</span>
                            </button>
                        </div>
                    </div>

                    <!-- 3. RINGKASAN TOTAL BERAT, VALIDASI MIN/MAKS & ESTIMASI POIN -->
                    <div class="space-y-3">
                        <div id="summaryCard" class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-eco-dark text-white p-5 rounded-2xl shadow-sm transition-colors">
                            <div class="border-b sm:border-b-0 sm:border-r border-white/15 pb-3 sm:pb-0 sm:pr-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] uppercase tracking-wider text-eco-sage font-bold block">Total Berat / Kuota Maks</span>
                                    <span id="quota_percentage" class="text-[11px] font-bold text-eco-cream/80">0%</span>
                                </div>
                                <p class="text-2xl font-heading font-bold mt-1">
                                    <span id="total_weight_display">0</span> 
                                    <span class="text-sm font-normal text-eco-cream/80">/ <span id="max_weight_display">{{ $hasActivePickup ? '100' : '20' }}</span> kg</span>
                                </p>
                                <div class="w-full bg-white/15 rounded-full h-1.5 mt-2.5">
                                    <div id="weight_progress_bar" class="bg-eco-sage h-1.5 rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:pl-2">
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider text-eco-sage font-bold block">Total Estimasi Poin</span>
                                    <p class="text-2xl font-heading font-bold mt-1"><span id="total_points_display">0</span> <span class="text-sm font-normal text-eco-sage">Pts</span></p>
                                </div>
                                <span class="text-3xl">✨</span>
                            </div>
                        </div>

                        <!-- Peringatan Jika Berat Di Bawah Minimal Pickup (< 7 kg) -->
                        <div id="minWeightWarning" class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="text-lg">⚖️</span>
                                <div>
                                    <p class="font-bold">Berat belum memenuhi syarat minimal penjemputan (<span id="warning_min_kg">7</span> kg)!</p>
                                    <p class="mt-0.5 text-amber-800">Untuk setoran di bawah 7 kg, silakan antar langsung ke <strong>Pos Drop-off Surabaya Barat</strong> atau tambah berat sampah Anda.</p>
                                </div>
                            </div>
                            <button type="button" onclick="setMethod('dropoff')" class="shrink-0 px-3.5 py-2 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream font-bold text-xs transition shadow-sm">
                                📍 Alihkan ke Drop-off
                            </button>
                        </div>

                        <!-- Peringatan Jika Berat Melebihi Maksimal -->
                        <div id="maxWeightWarning" class="hidden p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-800 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="text-lg">⚠️</span>
                                <div>
                                    <p class="font-bold">Total berat melebihi batas maksimal (<span id="warning_max_kg">20</span> kg)!</p>
                                    <p class="mt-0.5 text-rose-700" id="warning_suggestion">Kapasitas armada kurir keliling Surabaya maksimal 20 kg per angkut. Kurangi berat atau alihkan ke Drop-off Surabaya Barat (hingga 100 kg).</p>
                                </div>
                            </div>
                            <button type="button" id="btnSwitchDropoffMax" onclick="setMethod('dropoff')" class="shrink-0 px-3.5 py-2 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream font-bold text-xs transition shadow-sm">
                                📍 Alihkan ke Drop-off
                            </button>
                        </div>
                    </div>

                    <!-- 4. CATATAN TAMBAHAN USER (PATOKAN RUMAH / INFO KURIR) -->
                    <div>
                        <label for="user_notes" class="block text-sm font-semibold text-eco-dark mb-1">Patokan Rumah & Catatan Tambahan (Opsional)</label>
                        <textarea id="user_notes" rows="2"
                            class="mt-1 block w-full rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-sm"
                            placeholder="Misal: Rumah pagar hijau samping warung / Hubungi WA saat kurir mendekat">{{ old('notes') }}</textarea>
                    </div>

                    <!-- TOMBOL SUBMIT -->
                    <div class="flex flex-col-reverse sm:flex-row justify-between items-center gap-3 pt-5 border-t border-gray-100">
                        <a href="{{ route('dashboard') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-xl bg-white hover:bg-stone-100 border border-stone-200 text-[#2E5339] text-sm font-bold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                            Batal &amp; Kembali
                        </a>
                        <button type="submit" id="submitBtn" class="w-full sm:w-auto bg-eco-dark hover:bg-emerald-900 disabled:bg-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed text-eco-cream font-bold px-8 py-3 rounded-xl transition shadow-md text-sm">
                            🚀 Kirim Pengajuan Setor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const hasActivePickup = @json($hasActivePickup);
        const userDefaultAddress = @json(auth()->user()->address ?? '');
        const dropoffSurabayaBaratAddress = '[DROP-OFF SURABAYA BARAT] Eco-Hub Surabaya Barat — Jl. Raya Lontar No. 128, Kec. Sambikerep, Surabaya Barat (Akses TPA Benowo)';

        let currentMethod = hasActivePickup ? 'dropoff' : 'pickup';
        let currentMinWeight = hasActivePickup ? 0.1 : 7;
        let currentMaxWeight = hasActivePickup ? 100 : 20;

        let selectedLat = -7.275713;
        let selectedLng = 112.687513;
        let manualAddressTimer = null;

        const map = L.map('surabayaMap').setView([selectedLat, selectedLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const marker = L.marker([selectedLat, selectedLng], { draggable: true }).addTo(map);

        marker.on('dragend', function () {
            const pos = marker.getLatLng();
            updatePinLocation(pos.lat, pos.lng, true);
        });

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updatePinLocation(e.latlng.lat, e.latlng.lng, true);
        });

        function updatePinLocation(lat, lng, fetchAddress = true) {
            selectedLat = lat;
            selectedLng = lng;
            document.getElementById('lat').value = lat;
            document.getElementById('lng').value = lng;
            document.getElementById('coordDisplay').textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            document.getElementById('googleMapsPreviewLink').href = `https://maps.google.com/?q=${lat.toFixed(6)},${lng.toFixed(6)}`;
            
            if (fetchAddress && currentMethod === 'pickup') {
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data && data.display_name) {
                            document.getElementById('mapSearchInput').value = data.display_name;
                            document.getElementById('final_address').value = data.display_name;
                        }
                    })
                    .catch(() => {});
            }
        }

        // Otomatis geser pin peta saat user mengetik alamat di kolom mapSearchInput
        function handleManualAddressInput() {
            if (currentMethod !== 'pickup') return;

            const rawAddress = document.getElementById('mapSearchInput').value.trim();
            document.getElementById('final_address').value = rawAddress;

            clearTimeout(manualAddressTimer);
            if (rawAddress.length < 5) return;

            const spinner = document.getElementById('geocodingSpinner');
            const badge = document.getElementById('syncStatusBadge');

            manualAddressTimer = setTimeout(() => {
                spinner.classList.remove('hidden');
                badge.classList.add('hidden');

                const cleanedQuery = rawAddress
                    .replace(/\bno\.?\s*\d+[a-zA-Z]?\b/gi, '')
                    .replace(/\brt\.?\s*\d+\b/gi, '')
                    .replace(/\brw\.?\s*\d+\b/gi, '')
                    .trim();

                const searchQuery = cleanedQuery.toLowerCase().includes('surabaya')
                    ? cleanedQuery
                    : `${cleanedQuery}, Surabaya`;

                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(searchQuery)}&limit=1`)
                    .then(res => res.json())
                    .then(results => {
                        spinner.classList.add('hidden');
                        if (results && results.length > 0) {
                            const lat = parseFloat(results[0].lat);
                            const lng = parseFloat(results[0].lon);
                            map.setView([lat, lng], 16);
                            marker.setLatLng([lat, lng]);
                            updatePinLocation(lat, lng, false);
                            badge.classList.remove('hidden');
                        }
                    })
                    .catch(() => {
                        spinner.classList.add('hidden');
                    });
            }, 1000);
        }

        if (!hasActivePickup && userDefaultAddress.trim().length >= 5) {
            handleManualAddressInput();
        }

        function useCurrentLocation() {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung fitur lokasi GPS.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    map.setView([lat, lng], 16);
                    marker.setLatLng([lat, lng]);
                    updatePinLocation(lat, lng, true);
                },
                () => {
                    alert('Tidak dapat mengakses GPS otomatis pada HTTP lokal. Silakan ketik alamat di kolom pencarian atau klik langsung pada peta Surabaya.');
                }
            );
        }

        function searchSurabayaLocation() {
            const query = document.getElementById('mapSearchInput').value.trim();
            if (!query) return;

            document.getElementById('final_address').value = query;
            const spinner = document.getElementById('geocodingSpinner');
            const badge = document.getElementById('syncStatusBadge');
            spinner.classList.remove('hidden');
            badge.classList.add('hidden');

            const cleanedQuery = query
                .replace(/\bno\.?\s*\d+[a-zA-Z]?\b/gi, '')
                .replace(/\brt\.?\s*\d+\b/gi, '')
                .replace(/\brw\.?\s*\d+\b/gi, '')
                .trim();

            const searchQuery = cleanedQuery.toLowerCase().includes('surabaya')
                ? cleanedQuery
                : `${cleanedQuery}, Surabaya`;

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(searchQuery)}&limit=1`)
                .then(res => res.json())
                .then(results => {
                    spinner.classList.add('hidden');
                    if (results && results.length > 0) {
                        const lat = parseFloat(results[0].lat);
                        const lng = parseFloat(results[0].lon);
                        map.setView([lat, lng], 16);
                        marker.setLatLng([lat, lng]);
                        updatePinLocation(lat, lng, false);
                        badge.classList.remove('hidden');
                    } else {
                        alert('Lokasi tidak ditemukan di area Surabaya. Coba nama jalan atau kecamatan lain.');
                    }
                })
                .catch(() => {
                    spinner.classList.add('hidden');
                    alert('Gagal mencari lokasi. Periksa koneksi internet Anda.');
                });
        }

        function addWasteRow() {
            const container = document.getElementById('wasteItemsContainer');
            const firstRow = container.querySelector('.waste-row');
            const newRow = firstRow.cloneNode(true);
            newRow.querySelector('.item-weight').value = '';
            container.appendChild(newRow);
            updateRemoveButtons();
            recalculateAll();
        }

        function removeWasteRow(button) {
            const container = document.getElementById('wasteItemsContainer');
            if (container.querySelectorAll('.waste-row').length > 1) {
                button.closest('.waste-row').remove();
                updateRemoveButtons();
                recalculateAll();
            }
        }

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.waste-row');
            rows.forEach(row => {
                const btn = row.querySelector('.btn-remove');
                btn.classList.toggle('hidden', rows.length <= 1);
            });
        }

        function recalculateAll() {
            const rows = document.querySelectorAll('.waste-row');
            let totalWeight = 0;
            let totalPoints = 0;

            rows.forEach(row => {
                const select = row.querySelector('.item-type');
                const weightInput = row.querySelector('.item-weight');
                const rate = parseInt(select.options[select.selectedIndex].dataset.rate) || 0;
                const weight = parseFloat(weightInput.value) || 0;
                totalWeight += weight;
                totalPoints += (weight * rate);
            });

            document.getElementById('total_weight_display').textContent = totalWeight.toFixed(1);
            document.getElementById('max_weight_display').textContent = currentMaxWeight;
            document.getElementById('total_points_display').textContent = Math.round(totalPoints).toLocaleString('id-ID');

            document.getElementById('weight_rule_badge').textContent = currentMethod === 'pickup'
                ? `Min. ${currentMinWeight} kg – Maks. ${currentMaxWeight} kg`
                : `Bebas Minimal – Maks. ${currentMaxWeight} kg`;

            const percentage = Math.min(100, Math.round((totalWeight / currentMaxWeight) * 100));
            const progressBar = document.getElementById('weight_progress_bar');
            const minWarningBox = document.getElementById('minWeightWarning');
            const maxWarningBox = document.getElementById('maxWeightWarning');
            const btnSwitchDropoffMax = document.getElementById('btnSwitchDropoffMax');
            const submitBtn = document.getElementById('submitBtn');
            const summaryCard = document.getElementById('summaryCard');

            document.getElementById('quota_percentage').textContent = Math.round((totalWeight / currentMaxWeight) * 100) + '%';
            progressBar.style.width = percentage + '%';

            minWarningBox.classList.add('hidden');
            maxWarningBox.classList.add('hidden');
            summaryCard.classList.remove('ring-2', 'ring-rose-500', 'ring-amber-400');
            progressBar.className = 'bg-eco-sage h-1.5 rounded-full transition-all duration-300';
            submitBtn.disabled = false;

            if (totalWeight > 0 && totalWeight < currentMinWeight) {
                progressBar.className = 'bg-amber-400 h-1.5 rounded-full transition-all duration-300';
                summaryCard.classList.add('ring-2', 'ring-amber-400');
                minWarningBox.classList.remove('hidden');
                document.getElementById('warning_min_kg').textContent = currentMinWeight;
                submitBtn.disabled = true;
            } else if (totalWeight > currentMaxWeight) {
                progressBar.className = 'bg-rose-500 h-1.5 rounded-full transition-all duration-300';
                summaryCard.classList.add('ring-2', 'ring-rose-500');
                maxWarningBox.classList.remove('hidden');
                document.getElementById('warning_max_kg').textContent = currentMaxWeight;

                if (currentMethod === 'pickup') {
                    document.getElementById('warning_suggestion').textContent = 'Kapasitas armada kurir keliling Surabaya maksimal 20 kg per angkut. Kurangi berat atau alihkan ke Drop-off Surabaya Barat (hingga 100 kg).';
                    btnSwitchDropoffMax.classList.remove('hidden');
                } else {
                    document.getElementById('warning_suggestion').textContent = 'Batas maksimal sekali setor di Eco-Hub Surabaya Barat adalah 100 kg. Silakan sesuaikan berat sampah Anda.';
                    btnSwitchDropoffMax.classList.add('hidden');
                }

                submitBtn.disabled = true;
            }
        }

        document.getElementById('setorForm').addEventListener('submit', function(e) {
            if (currentMethod === 'pickup') {
                const typedAddress = document.getElementById('mapSearchInput').value.trim();
                if (!typedAddress) {
                    e.preventDefault();
                    alert('Silakan ketik atau pilih titik alamat penjemputan terlebih dahulu.');
                    document.getElementById('mapSearchInput').focus();
                    return;
                }
                document.getElementById('final_address').value = typedAddress;
            } else {
                document.getElementById('final_address').value = dropoffSurabayaBaratAddress;
            }

            const rows = document.querySelectorAll('.waste-row');
            let types = [];
            let detailLines = [];
            let totalWeight = 0;

            rows.forEach(row => {
                const select = row.querySelector('.item-type');
                const typeName = select.value;
                const weight = parseFloat(row.querySelector('.item-weight').value) || 0;

                if (weight > 0) {
                    totalWeight += weight;
                    if (!types.includes(typeName)) {
                        types.push(typeName);
                    }
                    detailLines.push(`${typeName}: ${weight} kg`);
                }
            });

            if (totalWeight < currentMinWeight || totalWeight > currentMaxWeight) {
                e.preventDefault();
                return;
            }

            document.getElementById('final_waste_type').value = types.length > 1
                ? `Campuran (${types.join(', ')})`
                : (types[0] || 'Plastik');

            document.getElementById('final_estimated_weight').value = totalWeight.toFixed(1);

            const extraNote = document.getElementById('user_notes').value.trim();
            const sessionChoice = document.getElementById('pickup_session').value;

            const dispatchInfo = currentMethod === 'pickup'
                ? `[PICKUP | ${sessionChoice} | GPS:${selectedLat.toFixed(6)},${selectedLng.toFixed(6)} | Tujuan: TPA Benowo]`
                : `[DROP-OFF SURABAYA BARAT | Tujuan: TPA Benowo]`;

            let combinedNotes = `${dispatchInfo} [Rincian: ${detailLines.join(' | ')}]`;
            if (extraNote) {
                combinedNotes += ` — Catatan: ${extraNote}`;
            }
            document.getElementById('final_notes').value = combinedNotes;
        });

        function setMethod(method) {
            if (method === 'pickup' && hasActivePickup) {
                return;
            }

            currentMethod = method;
            const btnPickup = document.getElementById('btnPickup');
            const btnDropoff = document.getElementById('btnDropoff');
            const pickupSub = btnPickup.querySelector('.subtitle');
            const dropoffSub = btnDropoff.querySelector('.subtitle');
            const pickupMapSection = document.getElementById('pickupMapSection');
            const dropoffBox = document.getElementById('dropoffLocationBox');
            const finalAddressInput = document.getElementById('final_address');

            if (method === 'pickup') {
                currentMinWeight = 7;
                currentMaxWeight = 20;

                btnPickup.className = 'p-3 sm:p-4 rounded-xl border-2 border-eco-dark bg-eco-dark text-white text-left transition flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-3';
                if (pickupSub) pickupSub.className = 'subtitle text-[11px] sm:text-xs text-white/80';

                btnDropoff.className = 'p-3 sm:p-4 rounded-xl border-2 border-gray-200 bg-white text-eco-dark hover:border-eco-sage text-left transition flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-3';
                if (dropoffSub) dropoffSub.className = 'subtitle text-[11px] sm:text-xs text-gray-500';

                pickupMapSection.classList.remove('hidden');
                dropoffBox.classList.add('hidden');
                finalAddressInput.value = document.getElementById('mapSearchInput').value.trim();
                setTimeout(() => map.invalidateSize(), 200);
            } else {
                currentMinWeight = 0.1;
                currentMaxWeight = 100;

                btnDropoff.className = 'p-3 sm:p-4 rounded-xl border-2 border-eco-dark bg-eco-dark text-white text-left transition flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-3';
                if (dropoffSub) dropoffSub.className = 'subtitle text-[11px] sm:text-xs text-white/80';

                if (!hasActivePickup) {
                    btnPickup.className = 'p-3 sm:p-4 rounded-xl border-2 border-gray-200 bg-white text-eco-dark hover:border-eco-sage text-left transition flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-3';
                    if (pickupSub) pickupSub.className = 'subtitle text-[11px] sm:text-xs text-gray-500';
                }

                pickupMapSection.classList.add('hidden');
                dropoffBox.classList.remove('hidden');
                finalAddressInput.value = dropoffSurabayaBaratAddress;
            }

            recalculateAll();
        }
    </script>
</x-app-layout>