<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PickupController extends Controller
{
    // 1. Menampilkan daftar pengajuan sampah milik Warga yang sedang login
    public function index()
    {
        $pickups = Auth::user()->pickups()->latest()->get();
        return view('pickups.index', compact('pickups'));
    }

    // 2. Menampilkan form pengajuan setor sampah baru untuk Warga
    public function create()
    {
        return view('pickups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'waste_type'       => 'required|string|max:255',
            'estimated_weight' => 'required|numeric|min:0.1',
            'address'          => 'required|string',
            'notes'            => 'nullable|string',
            'pickup_date'      => 'required|date|after_or_equal:today',
            'is_recurring'     => 'nullable|boolean',
            'recurring_days'   => 'nullable|array',
            'recurring_days.*' => 'integer|between:1,7',
        ]);

        $isRecurring = $request->boolean('is_recurring');
        $recurringDays = ($isRecurring && !empty($request->recurring_days) && $request->recurring_mode !== 'daily')
            ? array_map('intval', $request->recurring_days)
            : null;

        $userId = auth()->id();
        $pickupDate = $request->pickup_date ?? now()->toDateString();
        $session = $request->session ?? 'Sesi Pagi'; // sesuaikan dengan nama input sesi di form kamu

        // Hitung total berat yang sudah diajukan customer pada tanggal & sesi yang sama (selain yang dibatalkan/ditolak)
        $existingWeight = \App\Models\Pickup::where('user_id', $userId)
            ->whereDate('pickup_date', $pickupDate)
            ->where('notes', 'like', "%{$session}%")
            ->whereNotIn('status', ['dibatalkan', 'cancelled', 'ditolak', 'rejected'])
            ->sum('estimated_weight');

        $newWeight = (float) $request->estimated_weight;

        if (($existingWeight + $newWeight) > 20) {
            $sisa = max(0, 20 - $existingWeight);
            return back()
                ->withInput()
                ->withErrors([
                    'estimated_weight' => "Kuota penjemputan {$session} pada {$pickupDate} sudah penuh / melebihi batas 20 kg. Sisa kuota Anda: {$sisa} kg."
                ]);
        }
        
        Pickup::create([
            'user_id'          => Auth::id(),
            'waste_type'       => $request->waste_type,
            'estimated_weight' => $request->estimated_weight,
            'address'          => $request->address,
            'notes'            => $request->notes,
            'status'           => 'pending',
            'pickup_date'      => $request->pickup_date,
            'is_recurring'     => $isRecurring,
            'recurring_days'   => $recurringDays,
            'skipped_dates'    => [],
        ]);

        return redirect()->route('pickups.index')->with('success', 'Pengajuan setor sampah berhasil dikirim!');
    }

    // 4. Menampilkan daftar seluruh antrean pengajuan sampah untuk Mitra Kurir
    public function kurirIndex()
    {
        $pickups = Pickup::with('user')->latest()->get();
        return view('kurir.pickups', compact('pickups'));
    }

    // 5. Mengubah status pengajuan sampah oleh Mitra Kurir
    public function updateStatus(Request $request, Pickup $pickup)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,dibatalkan',
        ]);

        $pickup->update([
            'status' => $request->status,
        ]);

        // Jika status diubah menjadi 'selesai', tambahkan poin ke akun Warga (misal: 100 poin per kg)
        if ($request->status === 'selesai') {
            $user = $pickup->user;
            $earnedPoints = (int) ($pickup->estimated_weight * 100);
            $user->increment('points', $earnedPoints);
            $user->increment('total_points', $earnedPoints);
        }

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }
}