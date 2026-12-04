<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
                {{ __('Riwayat Setor Sampah Saya') }}
            </h2>
            <a href="{{ route('pickups.create') }}" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream px-4 py-2 rounded-xl text-sm font-semibold transition">
                + Ajukan Setor Sampah
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-eco-cream min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-eco-sage/30 p-6">
                @if($pickups->isEmpty())
                    <div class="text-center py-8">
                        <p class="text-gray-500 text-sm">Belum ada pengajuan penjemputan sampah.</p>
                        <a href="{{ route('pickups.create') }}" class="mt-3 inline-block text-eco-dark font-semibold text-sm underline">
                            Ajukan setor sampah pertama Anda
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs text-eco-dark font-semibold uppercase tracking-wider bg-eco-cream/50">
                                    <th class="p-4">Tanggal</th>
                                    <th class="p-4">Jenis Sampah</th>
                                    <th class="p-4">Perkiraan Berat</th>
                                    <th class="p-4">Alamat</th>
                                    <th class="p-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($pickups as $pickup)
                                    <tr class="text-sm hover:bg-gray-50 transition">
                                        <td class="p-4 text-gray-600">{{ $pickup->created_at->format('d M Y H:i') }}</td>
                                        <td class="p-4 font-semibold text-eco-dark">{{ $pickup->waste_type }}</td>
                                        <td class="p-4 text-gray-700">{{ $pickup->estimated_weight }} kg</td>
                                        <td class="p-4 text-gray-500">{{ Str::limit($pickup->address, 30) }}</td>
                                        <td class="p-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                {{ $pickup->status === 'selesai' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : '' }}
                                                {{ $pickup->status === 'pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                                                {{ $pickup->status === 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                                                {{ $pickup->status === 'dibatalkan' ? 'bg-rose-100 text-rose-800 border border-rose-200' : '' }}">
                                                {{ ucfirst($pickup->status) }}
                                            </span>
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