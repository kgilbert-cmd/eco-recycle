<x-app-layout>
    <div class="py-8 min-h-screen bg-eco-cream" style="background-color: #F7F5EE;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="font-heading font-bold text-lg text-eco-dark">
                            📋 Daftar Lengkap Permintaan Customer
                        </h3>
                        <p class="text-xs text-gray-500">
                            Pantau detail warga, kategori sampah, berat, metode setor, dan status penyelesaian kurir.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <input type="text" id="adminSearchInput" placeholder="Cari nama warga / alamat..."
                               class="rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs py-2 px-3.5 w-56">

                        <select id="adminStatusFilter"
                                class="rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs py-2 px-3 font-semibold text-eco-dark">
                            <option value="all">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-100" style="max-height: 520px; overflow-y: auto;">
                    <table class="w-full text-left border-collapse" id="adminRequestsTable">
                        <thead class="bg-white shadow-sm" style="position: sticky; top: 0; z-index: 10;">
                            <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                <th class="py-3 px-3">Tanggal</th>
                                <th class="py-3 px-3">Customer</th>
                                <th class="py-3 px-3">Metode & Lokasi</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3 text-right">Berat</th>
                                <th class="py-3 px-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($allPickups as $item)
                                @php
                                    $isDone = in_array($item->status, ['selesai', 'completed']);
                                    $isDropoff = str_starts_with($item->address ?? '', '[DROP-OFF');
                                @endphp
                                <tr class="hover:bg-eco-cream/40 transition request-row"
                                    data-status="{{ $isDone ? 'selesai' : 'pending' }}"
                                    data-search="{{ strtolower(($item->user->name ?? '') . ' ' . $item->address . ' ' . $item->waste_type) }}">
                                    <td class="py-3.5 px-3 whitespace-nowrap text-gray-500 font-medium">
                                        {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <p class="font-bold text-eco-dark">{{ $item->user->name ?? 'Warga Surabaya' }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $item->user->email ?? '' }}</p>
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
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[11px]">
                                                ⏳ {{ ucfirst($item->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-gray-400">
                                        Belum ada data permintaan setor sampah.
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