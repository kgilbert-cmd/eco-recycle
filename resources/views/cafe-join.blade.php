<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Kerja Sama Kafe — Eco-Recycle Surabaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lora:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.cursor')
</head>
<body class="bg-[#F3EDE0] text-[#2E5339] font-sans antialiased min-h-screen flex flex-col justify-center py-10 px-4">

    <div class="max-w-lg w-full mx-auto">
        <!-- Tombol Kembali -->
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#2E5339] hover:text-emerald-800 mb-5 transition">
            &larr; Kembali ke Beranda
        </a>

        <!-- Kartu Form -->
        <div class="bg-white rounded-3xl border border-[#8BB882]/40 p-7 sm:p-8 shadow-sm">
            <div class="mb-6">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-emerald-800 bg-[#F3EDE0] px-3 py-1 rounded-full mb-2">
                    Kemitraan Eco-Cup
                </span>
                <h1 class="font-serif font-bold text-2xl text-[#2E5339]">
                    Form Pengajuan Mitra Kafe
                </h1>
                <p class="text-sm text-gray-600 mt-1">
                    Lengkapi data kafe Anda untuk diverifikasi oleh Admin Eco-Recycle Surabaya.
                </p>
            </div>

            <!-- Pesan Sukses -->
            <!-- @if (session('success'))
                <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                    ✅ {{ session('success') }}
                </div>
            @endif -->

            <!-- Pesan Error Validasi -->
            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('cafe-join.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="cafe_name" class="block text-xs font-bold text-[#2E5339] mb-1">Nama Kafe / Brand</label>
                    <input type="text" id="cafe_name" name="cafe_name" value="{{ old('cafe_name') }}" required
                           placeholder="Contoh: Kopi Senja Surabaya"
                           class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#2E5339] focus:ring-[#2E5339]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="pic_name" class="block text-xs font-bold text-[#2E5339] mb-1">Nama PIC / Pemilik</label>
                        <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name') }}" required
                               placeholder="Nama lengkap"
                               class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#2E5339] focus:ring-[#2E5339]">
                    </div>
                    <div>
                        <label for="whatsapp" class="block text-xs font-bold text-[#2E5339] mb-1">No. WhatsApp Aktif</label>
                        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required
                               placeholder="0812xxxxxxxx"
                               class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#2E5339] focus:ring-[#2E5339]">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-[#2E5339] mb-1">Email Kafe (untuk akun login mitra)</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="halo@namakafe.com"
                           class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#2E5339] focus:ring-[#2E5339]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Password Akun Mitra</label>
                        <input type="password" name="password" placeholder="Minimal 8 karakter" required
                            class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                        @error('password')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password" required
                            class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                    </div>
                </div>

                <div>
                    <label for="zone" class="block text-xs font-bold text-[#2E5339] mb-1">Zona</label>
                    <select id="zone" name="zone" required
                            class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#2E5339] focus:ring-[#2E5339]">
                        <option value="Surabaya" {{ old('zone', 'Surabaya') === 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                    </select>
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold text-[#2E5339] mb-1">Alamat Lengkap Outlet</label>
                    <textarea id="address" name="address" rows="2" required
                              placeholder="Jl. Raya ..., Kec. ..., Surabaya"
                              class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#2E5339] focus:ring-[#2E5339]">{{ old('address') }}</textarea>
                </div>

                <div>
                    <label for="promo_proposal" class="block text-xs font-bold text-[#2E5339] mb-1">Usulan Promo Tumbler <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <input type="text" id="promo_proposal" name="promo_proposal" value="{{ old('promo_proposal') }}"
                           placeholder="Contoh: Diskon 15% untuk bawa tumbler sendiri"
                           class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#2E5339] focus:ring-[#2E5339]">
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-[#2E5339] hover:bg-emerald-900 text-white font-bold text-sm transition cursor-pointer mt-2">
                    Kirim Pengajuan Kerja Sama
                </button>
            </form>
        </div>
    </div>


    @if (session('success'))
        <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div class="bg-white w-full max-w-md rounded-3xl border border-eco-sage/40 shadow-xl overflow-hidden text-center">
                <div class="p-6 pb-4">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl bg-emerald-100 text-eco-dark">
                        ✅
                    </div>
                    <h3 class="font-heading font-extrabold text-xl text-eco-dark">
                        Pengajuan Terkirim!
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                        {{ session('success') }}
                    </p>
                </div>

                <div class="bg-eco-cream/60 px-6 py-4 flex justify-center border-t border-gray-100">
                    <a href="{{ url('/') }}"
                    class="px-8 py-2.5 rounded-xl bg-eco-dark text-white text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md active:translate-y-0 cursor-pointer">
                        Oke
                    </a>
                </div>
            </div>
        </div>
    @endif

</body>
</html>