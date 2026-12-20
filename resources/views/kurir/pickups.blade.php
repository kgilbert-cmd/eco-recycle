<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
            {{ __('Kelola Antrean Penjemputan Sampah') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-eco-sage/30 p-6">
                @if($pickups->isEmpty())
                    <p class="text-gray-500 text-center py-8 text-sm">Belum ada pengajuan sampah dari warga.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs text-eco-dark font-semibold uppercase tracking-wider bg-eco-cream/50">
                                    <th class="p-4">Warga</th>
                                    <th class="p-4">Jenis Sampah</th>
                                    <th class="p-4">Berat (kg)</th>
                                    <th class="p-4">Alamat</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Aksi Konfirmasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($pickups as $pickup)
                                    <tr class="text-sm hover:bg-gray-50 transition">
                                        <td class="p-4 font-semibold text-eco-dark">{{ $pickup->user->name }}</td>
                                        <td class="p-4 text-gray-700">{{ $pickup->waste_type }}</td>
                                        <td class="p-4 font-mono text-gray-800">{{ $pickup->estimated_weight }} kg</td>
                                        <td class="p-4 text-gray-500 text-xs max-w-xs">{{ $pickup->address }}</td>
                                        <td class="p-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold inline-block
                                                {{ $pickup->status === 'selesai' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : '' }}
                                                {{ $pickup->status === 'pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                                                {{ $pickup->status === 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                                                {{ $pickup->status === 'dibatalkan' ? 'bg-rose-100 text-rose-800 border border-rose-200' : '' }}
                                                {{ $pickup->status === 'menunggu_konfirmasi_reschedule' ? 'bg-orange-100 text-orange-800 border border-orange-200' : '' }}
                                                {{ $pickup->status === 'dijadwalkan_ulang' ? 'bg-indigo-100 text-indigo-800 border border-indigo-200' : '' }}">
                                                {{ ucfirst(str_replace('_', ' ', $pickup->status)) }}
                                            </span>
                                            @if($pickup->proposed_pickup_time)
                                                <div class="text-[11px] text-gray-500 mt-1">
                                                    Jadwal baru: {{ $pickup->proposed_pickup_time->format('d M Y, H:i') }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="p-4 space-y-2">
                                            <form action="{{ route('kurir.pickups.update', $pickup->id) }}" method="POST" class="flex gap-2 items-center">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="text-xs rounded-xl border-gray-300 focus:border-eco-sage focus:ring-eco-sage">
                                                    <option value="pending" {{ $pickup->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="diproses" {{ $pickup->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                    <option value="selesai" {{ $pickup->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                    <option value="dibatalkan" {{ $pickup->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                                </select>
                                                <button type="submit" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                    Update
                                                </button>
                                            </form>

                                            @if(!in_array($pickup->status, ['selesai', 'completed', 'dibatalkan']))
                                                <form action="{{ route('kurir.pickups.reschedule', $pickup->id) }}" method="POST" class="p-2.5 bg-amber-50 border border-amber-200 rounded-xl space-y-1.5">
                                                    @csrf
                                                    <div class="text-[11px] font-semibold text-amber-800">
                                                        Pemilik / Sampah Tidak Ada? Reschedule:
                                                    </div>
                                                    <input type="datetime-local" name="proposed_pickup_time" required
                                                           class="w-full text-xs rounded-lg border-amber-300 focus:border-amber-500 focus:ring-amber-500">
                                                    <div class="flex gap-1.5">
                                                        <select name="reschedule_reason" required
                                                                class="flex-1 text-xs rounded-lg border-amber-300 focus:border-amber-500 focus:ring-amber-500">
                                                            <option value="">-- Pilih Alasan --</option>
                                                            <option value="Pemilik rumah tidak ada">Pemilik rumah tidak ada</option>
                                                            <option value="Sampah belum siap / tidak ada">Sampah belum siap / tidak ada</option>
                                                            <option value="Akses lokasi terkendala">Akses lokasi terkendala</option>
                                                        </select>
                                                        <button type="submit"
                                                                class="bg-amber-600 hover:bg-amber-700 text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold transition whitespace-nowrap">
                                                            Kirim
                                                        </button>
                                                    </div>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>