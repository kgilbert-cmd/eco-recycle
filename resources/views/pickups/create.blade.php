<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
            {{ __('Form Pengajuan Setor Sampah') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-eco-cream min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-eco-sage/30">
                <form action="{{ route('pickups.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-eco-dark mb-1">Jenis Sampah</label>
                        <select name="waste_type" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-eco-sage focus:ring-eco-sage text-sm" required>
                            <option value="">-- Pilih Jenis Sampah --</option>
                            <option value="Plastik">Plastik (Botol, Gelas, Kemasan)</option>
                            <option value="Kertas">Kertas & Karton/Dus</option>
                            <option value="Logam">Logam / Kaleng</option>
                            <option value="Kaca">Kaca / Botol Kaca</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-eco-dark mb-1">Perkiraan Berat (kg)</label>
                        <input type="number" step="0.1" name="estimated_weight" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-eco-sage focus:ring-eco-sage text-sm" placeholder="Contoh: 2.5" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-eco-dark mb-1">Alamat Penjemputan</label>
                        <textarea name="address" rows="3" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-eco-sage focus:ring-eco-sage text-sm" required>{{ auth()->user()->address }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-eco-dark mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="2" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-eco-sage focus:ring-eco-sage text-sm" placeholder="Misal: Ditaruh di depan pagar rumah"></textarea>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                        <a href="{{ route('pickups.index') }}" class="text-gray-500 hover:text-eco-dark text-sm font-medium">
                            &larr; Batal & Kembali
                        </a>
                        <button type="submit" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream font-semibold px-6 py-2.5 rounded-xl transition shadow-sm text-sm">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>