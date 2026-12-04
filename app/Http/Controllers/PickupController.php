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

    // 3. Menyimpan pengajuan sampah baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'waste_type' => 'required|string|max:255',
            'estimated_weight' => 'required|numeric|min:0.1',
            'address' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        Pickup::create([
            'user_id' => Auth::id(),
            'waste_type' => $request->waste_type,
            'estimated_weight' => $request->estimated_weight,
            'address' => $request->address,
            'notes' => $request->notes,
            'status' => 'pending',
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
        }

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }
}