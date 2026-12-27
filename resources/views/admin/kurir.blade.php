<x-app-layout>
    <div class="py-8 bg-eco-cream min-h-screen"
         x-data="{
            showAddModal: false,
            showEditModal: false,
            editData: { id: '', name: '', email: '' },
            openEdit(courier) {
                this.editData = { id: courier.id, name: courier.name, email: courier.email };
                this.showEditModal = true;
            }
         }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-100 border border-emerald-200 text-emerald-800 text-sm font-bold">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-sm p-6 border border-gray-100">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="font-heading font-extrabold text-xl text-eco-dark">
                            🚚 Kelola Data Kurir
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Tambah kurir baru, perbarui profil/password, atau hapus akun kurir yang sudah tidak aktif.
                        </p>
                    </div>
                    <button @click="showAddModal = true"
                            class="px-4 py-2.5 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs font-bold transition">
                        + Tambah Kurir
                    </button>
                </div>

                <!-- Tabel Kurir -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 text-[11px] font-bold uppercase text-gray-400">
                                <th class="py-3 px-3">Nama Kurir</th>
                                <th class="py-3 px-3">Email Login</th>
                                <th class="py-3 px-3">Tanggal Bergabung</th>
                                <th class="py-3 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($couriers as $courier)
                                <tr class="hover:bg-eco-cream/40 transition">
                                    <td class="py-3.5 px-3 font-bold text-eco-dark">{{ $courier->name }}</td>
                                    <td class="py-3.5 px-3 text-gray-500">{{ $courier->email }}</td>
                                    <td class="py-3.5 px-3 text-gray-500">
                                        {{ $courier->created_at ? $courier->created_at->format('d M Y') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center justify-center gap-2">
                                            <button type="button"
                                                    @click="openEdit({{ Js::from($courier->only(['id', 'name', 'email'])) }})"
                                                    class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 text-[11px] font-bold transition">
                                                Edit
                                            </button>

                                            <form action="{{ route('admin.kurir.destroy', $courier->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kurir {{ $courier->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-[11px] font-bold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-gray-400">
                                        Belum ada data kurir. Klik "+ Tambah Kurir" untuk menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Tambah Kurir -->
        <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="showAddModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="font-heading font-bold text-lg text-eco-dark">➕ Tambah Kurir Baru</h3>
                    <button type="button" @click="showAddModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>
                <form action="{{ route('admin.kurir.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Contoh: Budi Santoso"
                               class="w-full rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Email Login</label>
                        <input type="email" name="email" required placeholder="kurir@ecorecycle.id"
                               class="w-full rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Password Awal</label>
                        <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs font-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Kurir -->
        <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="showEditModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="font-heading font-bold text-lg text-eco-dark">✏️ Edit Profil Kurir</h3>
                    <button type="button" @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>
                <form :action="'/admin/kurir/' + editData.id" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" x-model="editData.name" required
                               class="w-full rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Email Login</label>
                        <input type="email" name="email" x-model="editData.email" required
                               class="w-full rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Password Baru <span class="font-normal text-gray-400">(Kosongkan jika tidak diganti)</span></label>
                        <input type="password" name="password" minlength="6" placeholder="Isi hanya jika ingin reset password"
                               class="w-full rounded-xl border-gray-300 text-xs focus:border-eco-dark focus:ring-eco-dark">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-xs font-bold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-eco-dark hover:bg-emerald-900 text-eco-cream text-xs font-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>