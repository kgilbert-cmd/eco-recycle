<x-app-layout>
    <div class="py-8 min-h-screen bg-eco-cream" style="background-color: #F7F5EE;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Header -->
            <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="font-heading font-bold text-xl text-eco-dark">
                        👥 Data Customer
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Daftar seluruh warga terdaftar beserta informasi kontak dan tanggal bergabung.
                    </p>
                </div>

                <!-- Pencarian Cepat -->
                <div>
                    <input type="text" id="customerSearchInput" placeholder="Cari nama / email customer..."
                           class="rounded-xl border-gray-300 focus:border-eco-dark focus:ring-eco-dark text-xs py-2 px-3.5 w-64">
                </div>
            </div>

            <!-- Tabel Data Customer -->
            <div class="bg-white p-6 rounded-3xl border border-eco-sage/35 shadow-xs">
                <div class="overflow-x-auto rounded-xl border border-gray-100" style="max-height: 480px; overflow-y: auto;">
                    <table class="w-full text-left border-collapse" id="customersTable">
                        <thead class="bg-white shadow-sm" style="position: sticky; top: 0; z-index: 10;">
                            <tr class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                                <th class="py-3 px-4">#</th>
                                <th class="py-3 px-4">Nama Customer</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4">Tanggal Bergabung</th>
                                <th class="py-3 px-4 text-center">Status Akun</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($customers as $index => $customer)
                                <tr class="hover:bg-eco-cream/40 transition customer-row"
                                    data-search="{{ strtolower(($customer->name ?? '') . ' ' . ($customer->email ?? '')) }}">
                                    <td class="py-3.5 px-4 text-gray-400 font-medium">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-eco-dark">
                                        {{ $customer->name }}
                                    </td>
                                    <td class="py-3.5 px-4 text-gray-600">
                                        {{ $customer->email }}
                                    </td>
                                    <td class="py-3.5 px-4 text-gray-500 whitespace-nowrap">
                                        {{ $customer->created_at ? $customer->created_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[11px]">
                                            Aktif
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-gray-400">
                                        Belum ada data customer yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Script Pencarian Cepat -->
    <script>
        document.getElementById('customerSearchInput')?.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.customer-row').forEach(row => {
                const text = row.dataset.search || '';
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>