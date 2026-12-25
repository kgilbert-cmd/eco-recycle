<x-app-layout>
    <div class="py-8 min-h-screen bg-eco-cream" style="background-color: #F7F5EE;">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <!-- Tombol Kembali -->
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-600 hover:text-eco-dark mb-5 transition">
            ← Kembali ke Dashboard Admin
        </a>

        <div class="bg-white rounded-3xl border border-eco-sage/30 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-4 border-b border-gray-100">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-eco-cream text-eco-dark text-[11px] font-bold mb-2">
                        EDIT MITRA KAFE
                    </span>
                    <h1 class="font-heading font-extrabold text-2xl text-eco-dark">
                        {{ $partnership->cafe_name }}
                    </h1>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $partnership->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($partnership->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                    {{ ucfirst($partnership->status) }}
                </span>
            </div>

            <!-- Form Edit Data -->
            <form method="POST" action="{{ route('admin.partnerships.update', $partnership) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kafe / Brand</label>
                    <input type="text" name="cafe_name" value="{{ old('cafe_name', $partnership->cafe_name) }}" required
                           class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                    @error('cafe_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama PIC / Pemilik</label>
                        <input type="text" name="pic_name" value="{{ old('pic_name', $partnership->pic_name) }}" required
                               class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                        @error('pic_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">No. WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $partnership->whatsapp) }}" required
                               class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                        @error('whatsapp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email Kafe (Sinkron dengan Akun Login)</label>
                    <input type="email" name="email" value="{{ old('email', $partnership->email) }}" required
                           class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                    @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Zona</label>
                        <select name="zone" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                            <option value="Surabaya" {{ old('zone', $partnership->zone) === 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Status Kemitraan</label>
                        <select name="status" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                            <option value="pending" {{ old('status', $partnership->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ old('status', $partnership->status) === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ old('status', $partnership->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Lengkap Outlet</label>
                    <textarea name="address" rows="3" required
                              class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">{{ old('address', $partnership->address) }}</textarea>
                    @error('address') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Usulan Promo Tumbler</label>
                    <input type="text" name="promo_proposal" value="{{ old('promo_proposal', $partnership->promo_proposal) }}"
                           class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-eco-dark focus:ring-eco-dark">
                </div>

                <div class="pt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100">
                    <!-- Tombol Delete (buka form terpisah di bawah) -->
                    <button type="button"
                            onclick="document.getElementById('deleteCafeModal').classList.remove('hidden'); document.getElementById('deleteCafeModal').classList.add('flex');"
                            class="px-4 py-2.5 rounded-xl bg-red-50 text-red-700 border border-red-200 text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-red-600 hover:text-white hover:border-red-600 hover:shadow-md active:translate-y-0 cursor-pointer">
                        Hapus Kafe
                    </button>

                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-gray-700 text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-gray-100 hover:shadow-sm cursor-pointer">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-eco-dark text-white text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md active:translate-y-0 cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteCafeModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-white w-full max-w-md rounded-3xl border border-red-100 shadow-xl overflow-hidden text-center">
            <div class="p-6 pb-4">
                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center text-2xl bg-red-100 text-red-700">
                    🗑️
                </div>
                <h3 class="font-heading font-extrabold text-xl text-gray-900">
                    Hapus Kafe Ini?
                </h3>
                <p class="text-xs sm:text-sm text-gray-600 mt-2 leading-relaxed">
                    Data <strong class="text-gray-900">{{ $partnership->cafe_name }}</strong> beserta akun login <strong>mitra_kafe</strong> ({{ $partnership->email }}) akan dihapus permanen.
                </p>
            </div>
            <form method="POST" action="{{ route('admin.partnerships.destroy', $partnership) }}" class="bg-gray-50 px-6 py-4 flex items-center justify-end gap-2.5 border-t border-gray-100">
                @csrf
                @method('DELETE')
                <button type="button"
                        onclick="document.getElementById('deleteCafeModal').classList.add('hidden'); document.getElementById('deleteCafeModal').classList.remove('flex');"
                        class="px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-gray-700 text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-gray-100 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-red-600 text-white text-xs font-bold transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-red-700 hover:shadow-md active:translate-y-0 cursor-pointer">
                    Ya, Hapus Permanen
                </button>
            </form>
        </div>
    </div>
</x-app-layout>