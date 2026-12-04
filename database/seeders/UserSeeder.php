<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Warga / Pribadi
        User::create([
            'name' => 'Kelson (User Pribadi)',
            'email' => 'pribadi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pribadi',
            'phone' => '081234567890',
            'address' => 'Jl. Pemuda No. 123, Surabaya',
            'points' => 1200,
        ]);

        // 2. Akun Mitra Kurir / Bank Sampah
        User::create([
            'name' => 'Bank Sampah Clean & Green',
            'email' => 'kurir@mitra.com',
            'password' => Hash::make('password123'),
            'role' => 'mitra_kurir',
            'phone' => '089876543210',
            'address' => 'Jl. Raya Darmo No. 45, Surabaya',
        ]);

        // 3. Akun Mitra Kafe (Eco-Cup)
        User::create([
            'name' => 'Kopi Karsa Cafe',
            'email' => 'kafe@mitra.com',
            'password' => Hash::make('password123'),
            'role' => 'mitra_kafe',
            'phone' => '085566778899',
            'address' => 'Jl. Tunjungan No. 88, Surabaya',
        ]);
    }
}