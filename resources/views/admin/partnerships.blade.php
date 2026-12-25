<x-app-layout>
    <div class="py-8 min-h-screen bg-eco-cream" style="background-color: #F7F5EE;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Header -->
            <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="font-heading font-bold text-xl text-eco-dark">
                        ☕ Pengajuan Kemitraan Kafe
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Tinjau dan verifikasi data pendaftaran dari calon mitra kafe sebelum mengaktifkan akses akun mereka.
                    </p>
                </div>

                <div>
                    <input type="text" id="cafeSearchInput" placeholder="Cari nama kafe / PIC / email..."
                           class="rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs py-2 px-3.5 w-64">
                </div>
            </div>

            <!-- Tabel Mitra Kafe -->
            <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs">
                <div class="overflow-x-auto rounded-xl border border-gray-100" style="max-height: 520px; overflow-y: auto;">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-white shadow-sm" style="position: sticky; top: 0; z-index: 10;">
                            <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                <th class="py-3 px-4">Kafe & PIC</th>
                                <th class="py-3 px-4">Kontak</th>
                                <th class="py-3 px-4">Lokasi & Promo</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($partnerships as $cafe)
                                <tr class="hover:bg-eco-cream/40 transition cafe-row"
                                    data-search="{{ strtolower(($cafe->cafe_name ?? '') . ' ' . ($cafe->pic_name ?? '') . ' ' . ($cafe->email ?? '')) }}">
                                    <td class="py-3.5 px-4">
                                        <p class="font-bold text-eco-dark">{{ $cafe->cafe_name }}</p>
                                        <p class="text-[11px] text-gray-400">PIC: {{ $cafe->pic_name }}</p>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <p class="text-gray-700">{{ $cafe->email }}</p>
                                        <p class="text-[11px] text-gray-400">WA: {{ $cafe->whatsapp }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 max-w-xs">
                                        <p class="text-gray-700 leading-snug">{{ $cafe->address }}</p>
                                        @if ($cafe->promo_proposal)
                                            <p class="text-[11px] text-emerald-700 font-medium mt-1">
                                                Promo: {{ $cafe->promo_proposal }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if ($cafe->status === 'approved')
                                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px]">
                                                ✓ Disetujui
                                            </span>
                                        @elseif ($cafe->status === 'rejected')
                                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 font-extrabold text-[11px]">
                                                ✕ Ditolak
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[11px]">
                                                ⏳ Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5">
                                            @if ($cafe->status === 'pending')
                                                <form action="{{ route('admin.partnerships.approve', $cafe) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] transition">
                                                        Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.partnerships.reject', $cafe) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-2.5 py-1.5 rounded-lg bg-red-500 hover:bg-red-600 text-white font-bold text-[11px] transition">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('admin.partnerships.edit', $cafe) }}"
                                               class="px-2.5 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 font-bold text-[11px] transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.partnerships.destroy', $cafe) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kafe {{ $cafe->cafe_name }} beserta akun loginnya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-red-100 text-gray-600 hover:text-red-700 font-bold text-[11px] transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-gray-400">
                                        Belum ada pengajuan kemitraan kafe.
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
        document.getElementById('cafeSearchInput')?.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.cafe-row').forEach(row => {
                const text = row.dataset.search || '';
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>