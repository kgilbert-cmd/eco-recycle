<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-heading font-bold text-2xl text-eco-dark leading-tight">
                {{ __('Riwayat Penjemputan Sampah') }}
            </h2>
            <a href="{{ route('pickups.create') }}" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream px-4 py-2 rounded-xl text-sm font-semibold transition">
                + Ajukan Penjemputan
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

            @if(session('error'))
                <div class="p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-eco-sage/30 p-6">
                @if($pickups->isEmpty())
                    <p class="text-gray-500 text-center py-8 text-sm">Belum ada riwayat penjemputan sampah.</p>
                @else
                    <div class="space-y-4">
                        @foreach($pickups as $pickup)
                            <div class="p-5 border border-gray-200 rounded-2xl hover:border-eco-sage/50 transition">
                                <div class="flex flex-wrap justify-between items-start gap-4">
                                    <div class="space-y-1">
                                        <div class="font-semibold text-eco-dark text-base">
                                            {{ $pickup->waste_type }} ({{ $pickup->estimated_weight }} kg)
                                        </div>
                                        <div class="text-xs text-gray-500">{{ $pickup->address }}</div>
                                        @if($pickup->proposed_pickup_time)
                                            <div class="text-xs text-indigo-700 font-medium">
                                                Jadwal baru: {{ $pickup->proposed_pickup_time->format('d M Y, H:i') }}
                                            </div>
                                        @endif
                                    </div>

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $pickup->status === 'selesai' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : '' }}
                                        {{ $pickup->status === 'pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                                        {{ $pickup->status === 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                                        {{ $pickup->status === 'dibatalkan' ? 'bg-rose-100 text-rose-800 border border-rose-200' : '' }}
                                        {{ $pickup->status === 'menunggu_konfirmasi_reschedule' ? 'bg-orange-100 text-orange-800 border border-orange-200' : '' }}
                                        {{ $pickup->status === 'dijadwalkan_ulang' ? 'bg-indigo-100 text-indigo-800 border border-indigo-200' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $pickup->status)) }}
                                    </span>
                                </div>

                                {{-- Kotak Konfirmasi Reschedule jika kurir mengajukan pindah jadwal --}}
                                @if($pickup->status === 'menunggu_konfirmasi_reschedule')
                                    <div class="mt-4 p-4 bg-amber-50 border border-amber-300 rounded-xl space-y-3">
                                        <div>
                                            <p class="font-bold text-amber-900 text-sm">
                                                Kurir Mengajukan Pemindahan Jadwal
                                            </p>
                                            <p class="text-xs text-amber-800 mt-1">
                                                <strong>Alasan:</strong> {{ $pickup->reschedule_reason }}
                                            </p>
                                            <p class="text-xs text-amber-800">
                                                <strong>Usulan Waktu:</strong> {{ $pickup->proposed_pickup_time ? $pickup->proposed_pickup_time->format('d M Y, H:i') : '-' }}
                                            </p>
                                            @if($pickup->reschedule_expires_at)
                                                <p class="text-[11px] text-amber-700 mt-1">
                                                    Batas konfirmasi: {{ $pickup->reschedule_expires_at->diffForHumans() }} (otomatis dibatalkan jika tidak direspons).
                                                </p>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-3 items-center">
                                            <form action="{{ route('pickups.reschedule.accept', $pickup->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-eco-dark hover:bg-emerald-900 text-eco-cream px-4 py-2 rounded-lg text-xs font-semibold transition">
                                                    Setujui Jadwal
                                                </button>
                                            </form>

                                            <form action="{{ route('pickups.reschedule.counter', $pickup->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                                @csrf
                                                <input type="date" name="proposed_date" min="{{ date('Y-m-d') }}" required
                                                    class="text-xs rounded-lg border-amber-300 focus:border-amber-500 focus:ring-amber-500">

                                                <select name="proposed_session" required
                                                        class="text-xs rounded-lg border-amber-300 focus:border-amber-500 focus:ring-amber-500">
                                                    <option value="Sesi Pagi">Sesi Pagi (08:00 - 11:00)</option>
                                                    <option value="Sesi Sore">Sesi Sore (13:30 - 16:30)</option>
                                                </select>

                                                <button type="submit"
                                                        class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                                                    Ubah Waktu Lain
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>