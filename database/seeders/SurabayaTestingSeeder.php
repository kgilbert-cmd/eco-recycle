<?php

namespace Database\Seeders;

use App\Models\Pickup;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SurabayaTestingSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. BUAT 5 AKUN MITRA KURIR (MASING-MASING ZONA SURABAYA)
        $kurirBarat = User::updateOrCreate(
            ['email' => 'kurir.barat@ecorecycle.id'],
            ['name' => 'Kurir Armada Surabaya Barat', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );

        $kurirPusat = User::updateOrCreate(
            ['email' => 'kurir.pusat@ecorecycle.id'],
            ['name' => 'Kurir Armada Surabaya Pusat', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );

        $kurirTimur = User::updateOrCreate(
            ['email' => 'kurir.timur@ecorecycle.id'],
            ['name' => 'Kurir Armada Surabaya Timur', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );

        $kurirSelatan = User::updateOrCreate(
            ['email' => 'kurir.selatan@ecorecycle.id'],
            ['name' => 'Kurir Armada Surabaya Selatan', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );

        $kurirUtara = User::updateOrCreate(
            ['email' => 'kurir.utara@ecorecycle.id'],
            ['name' => 'Kurir Armada Surabaya Utara', 'password' => $password, 'role' => 'mitra_kurir', 'points' => 0]
        );

        // 2. BUAT 6 AKUN CUSTOMER WARGA SURABAYA
        $warga1 = User::updateOrCreate(
            ['email' => 'budi.pusat@ecorecycle.id'],
            ['name' => 'Budi Santoso (Tegalsari)', 'password' => $password, 'role' => 'pribadi', 'points' => 1500]
        );

        $warga2 = User::updateOrCreate(
            ['email' => 'siti.pusat@ecorecycle.id'],
            ['name' => 'Siti Aminah (Genteng)', 'password' => $password, 'role' => 'pribadi', 'points' => 5200] // Silver Tier
        );

        $warga3 = User::updateOrCreate(
            ['email' => 'andi.pusat@ecorecycle.id'],
            ['name' => 'Andi Wijaya (Bubutan)', 'password' => $password, 'role' => 'pribadi', 'points' => 800]
        );

        $warga4 = User::updateOrCreate(
            ['email' => 'rina.timur@ecorecycle.id'],
            ['name' => 'Rina Kusuma (Sukolilo)', 'password' => $password, 'role' => 'pribadi', 'points' => 2400]
        );

        $warga5 = User::updateOrCreate(
            ['email' => 'dimas.barat@ecorecycle.id'],
            ['name' => 'Dimas Pratama (Sambikerep)', 'password' => $password, 'role' => 'pribadi', 'points' => 3100]
        );

        $warga6 = User::updateOrCreate(
            ['email' => 'maya.selatan@ecorecycle.id'],
            ['name' => 'Maya Putri (Wonokromo)', 'password' => $password, 'role' => 'pribadi', 'points' => 1100]
        );

        // 3. DATA SIMULASI PICKUP DENGAN KOORDINAT GPS ASLI SURABAYA
        $dummyPickups = [
            // --- 4 TITIK DI SURABAYA PUSAT (SESI PAGI) UNTUK TESTING URUTAN RUTE #1 - #4 ---
            [
                'user_id' => $warga1->id,
                'address' => 'Jl. Basuki Rahmat No. 45, Kec. Tegalsari, Surabaya Pusat',
                'waste_type' => 'Plastik',
                'estimated_weight' => 6.5,
                'status' => 'pending',
                'notes' => 'Sesi Pagi (08:00 - 11:00) | GPS:-7.265512,112.741820 | Titip di pos satpam',
            ],
            [
                'user_id' => $warga2->id,
                'address' => 'Jl. Tunjungan No. 88, Kec. Genteng, Surabaya Pusat',
                'waste_type' => 'Logam & Kaleng',
                'estimated_weight' => 4.0,
                'status' => 'pending',
                'notes' => 'Sesi Pagi (08:00 - 11:00) | GPS:-7.258410,112.738950 | Kardus & kaleng sudah diikat',
            ],
            [
                'user_id' => $warga3->id,
                'address' => 'Jl. Semarang No. 12, Kec. Bubutan, Surabaya Pusat',
                'waste_type' => 'Kertas & Kardus',
                'estimated_weight' => 8.0,
                'status' => 'pending',
                'notes' => 'Sesi Pagi (08:00 - 11:00) | GPS:-7.250890,112.732110 | Rumah pagar hijau',
            ],
            [
                'user_id' => $warga1->id,
                'address' => 'Jl. Embong Malang No. 21, Kec. Genteng, Surabaya Pusat',
                'waste_type' => 'Kaca',
                'estimated_weight' => 5.0,
                'status' => 'pending',
                'notes' => 'Sesi Pagi (08:00 - 11:00) | GPS:-7.261200,112.735400 | Botol sirup dalam krat',
            ],

            // --- TITIK DI SURABAYA TIMUR (SESI PAGI & SORE) ---
            [
                'user_id' => $warga4->id,
                'address' => 'Jl. Arif Rahman Hakim No. 102, Kec. Sukolilo, Surabaya Timur',
                'waste_type' => 'Plastik',
                'estimated_weight' => 7.5,
                'status' => 'pending',
                'notes' => 'Sesi Pagi (08:00 - 11:00) | GPS:-7.288950,112.781420 | Dekat kampus ITS',
            ],
            [
                'user_id' => $warga4->id,
                'address' => 'Jl. Kertajaya Indah Tengah No. 14, Kec. Mulyorejo, Surabaya Timur',
                'waste_type' => 'Kertas & Kardus',
                'estimated_weight' => 11.0,
                'status' => 'pending',
                'notes' => 'Sesi Sore (13:30 - 16:30) | GPS:-7.278500,112.776200 | Kardus pindahan',
            ],

            // --- TITIK DI SURABAYA BARAT (SESI PAGI) ---
            [
                'user_id' => $warga5->id,
                'address' => 'Jl. Raya Lontar Permai No. 33, Kec. Sambikerep, Surabaya Barat',
                'waste_type' => 'Logam & Kaleng',
                'estimated_weight' => 5.5,
                'status' => 'pending',
                'notes' => 'Sesi Pagi (08:00 - 11:00) | GPS:-7.279120,112.671340 | Sebelah minimarket',
            ],

            // --- TITIK DI SURABAYA SELATAN (SESI PAGI) ---
            [
                'user_id' => $warga6->id,
                'address' => 'Jl. Ketintang Baru III No. 19, Kec. Gayungan, Surabaya Selatan',
                'waste_type' => 'Plastik',
                'estimated_weight' => 6.0,
                'status' => 'pending',
                'notes' => 'Sesi Pagi (08:00 - 11:00) | GPS:-7.314500,112.728900 | Kos putri lantai 1',
            ],
        ];

        foreach ($dummyPickups as $data) {
            Pickup::firstOrCreate(
                [
                    'user_id' => $data['user_id'],
                    'address' => $data['address'],
                ],
                $data
            );
        }
    }
}