<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Akun Admin Utama Eco-Recycle (Monitoring Permintaan & Grafik)
        User::updateOrCreate(
            ['email' => 'admin@ecorecycle.id'],
            [
                'name' => 'Admin Eco-Recycle Surabaya',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081100001111',
                'address' => 'Eco-Hub Jl. Raya Lontar No. 128, Surabaya Barat',
                'points' => 0,
            ]
        );

        // 1. Akun Warga / Pribadi
        User::updateOrCreate(
            ['email' => 'pribadi@gmail.com'],
            [
                'name' => 'Kelson (User Pribadi)',
                'password' => Hash::make('password123'),
                'role' => 'pribadi',
                'phone' => '081234567890',
                'address' => 'Jl. Pemuda No. 123, Surabaya',
                'points' => 1200,
            ]
        );

        // 2. Akun Mitra Kurir / Bank Sampah
        User::updateOrCreate(
            ['email' => 'kurir@mitra.com'],
            [
                'name' => 'Bank Sampah Clean & Green',
                'password' => Hash::make('password123'),
                'role' => 'mitra_kurir',
                'phone' => '089876543210',
                'address' => 'Jl. Raya Darmo No. 45, Surabaya',
            ]
        );

        // 3. Akun Mitra Kafe (Eco-Cup)
        User::updateOrCreate(
            ['email' => 'kafe@mitra.com'],
            [
                'name' => 'Kopi Karsa Cafe',
                'password' => Hash::make('password123'),
                'role' => 'mitra_kafe',
                'phone' => '085566778899',
                'address' => 'Jl. Tunjungan No. 88, Surabaya',
            ]
        );
    }
}