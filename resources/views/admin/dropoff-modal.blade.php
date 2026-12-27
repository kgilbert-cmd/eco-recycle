@php
    $customers = \App\Models\User::orderBy('name')->get();
@endphp

<div x-data="{
    showDropoffModal: false,
    items: [{ waste_type: 'Plastik', weight: '' }],
    addItem() {
        this.items.push({ waste_type: 'Plastik', weight: '' });
    },
    removeItem(index) {
        if (this.items.length > 1) {
            this.items.splice(index, 1);
        }
    }
}" class="inline-block">
    <!-- Tombol Pemicu -->
    <button type="button" @click="showDropoffModal = true"
            class="px-4 py-2 bg-eco-dark hover:bg-emerald-900 text-eco-cream rounded-xl text-xs font-bold transition shadow-xs flex items-center gap-1.5 cursor-pointer">
        <span>+ Input Drop-off</span>
    </button>

    <!-- Modal Form Input Drop-off Mendadak -->
    <div x-show="showDropoffModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 text-left">
        <div @click.away="showDropoffModal = false"
             class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="font-heading font-bold text-lg text-eco-dark">
                    🏢 Input Drop-off Mendadak
                </h3>
                <button type="button" @click="showDropoffModal = false"
                        class="text-gray-400 hover:text-gray-600 text-xl font-bold cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('admin.pickups.dropoff.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Customer: Bisa Ketik Sendiri atau Pilih dari Dropdown -->
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">
                        Nama Customer (Pilih atau Ketik Baru)
                    </label>
                    <input type="text"
                           name="customer_name"
                           list="customer-list"
                           required
                           placeholder="Ketik nama / pilih warga terdaftar..."
                           class="w-full rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                    <datalist id="customer-list">
                        @foreach($customers as $c)
                            <option value="{{ $c->name }} ({{ $c->email }})"></option>
                        @endforeach
                    </datalist>
                    <p class="text-[10px] text-gray-400 mt-1">
                        Jika memilih warga terdaftar, poin otomatis masuk ke akunnya. Jika ketik nama baru, dicatat sebagai tamu.
                    </p>
                </div>

                <!-- Daftar Jenis Sampah Dinamis (Bisa Tambah Lebih Dari 1) -->
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-gray-600">Daftar Jenis Sampah</label>
                        <button type="button" @click="addItem()"
                                class="text-[11px] font-bold text-emerald-700 hover:text-emerald-900 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-lg transition cursor-pointer">
                            + Tambah Jenis
                        </button>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-center gap-2">
                            <select :name="'items[' + index + '][waste_type]'"
                                    x-model="item.waste_type"
                                    required
                                    class="flex-1 rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                                <option value="Plastik">Plastik (500 pts/kg)</option>
                                <option value="Kertas & Kardus">Kertas & Kardus (300 pts/kg)</option>
                                <option value="Kaca">Kaca (400 pts/kg)</option>
                                <option value="Logam & Kaleng">Logam & Kaleng (800 pts/kg)</option>
                            </select>

                            <input type="number"
                                   :name="'items[' + index + '][weight]'"
                                   x-model="item.weight"
                                   step="0.1" min="0.1" required
                                   placeholder="Kg"
                                   class="w-24 rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">

                            <button type="button"
                                    @click="removeItem(index)"
                                    x-show="items.length > 1"
                                    class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg text-sm font-bold transition cursor-pointer"
                                    title="Hapus baris">
                                &times;
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Lokasi Eco-Hub -->
                <div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Lokasi Eco-Hub</label>
                        <input type="hidden" name="hub_location" value="Surabaya Barat">
                        <div class="w-full rounded-xl border border-gray-200 bg-eco-cream/50 px-3.5 py-2.5 text-xs font-semibold text-eco-dark">
                            📍 Eco-Hub Surabaya Barat — Jl. Raya Lontar No. 128, Kec. Sambikerep
                        </div>
                    </div>
                </div>

                <!-- Catatan -->
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Contoh: Diantar langsung tanpa janji"
                           class="w-full rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showDropoffModal = false"
                            class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs font-bold transition cursor-pointer">
                        Simpan & Tambah Poin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>