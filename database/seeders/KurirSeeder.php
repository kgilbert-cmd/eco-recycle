<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KurirSeeder extends Seeder
{
    public function run(): void
    {
        $kurirs = [
            [
                'name'     => 'Kurir A - Surabaya Pusat',
                'email'    => 'kurir.pusat@ecorecycle.id',
                'password' => Hash::make('password'),
                'role'     => 'mitra_kurir',
            ],
            [
                'name'     => 'Kurir B - Surabaya Timur',
                'email'    => 'kurir.timur@ecorecycle.id',
                'password' => Hash::make('password'),
                'role'     => 'mitra_kurir',
            ],
            [
                'name'     => 'Kurir C - Surabaya Barat',
                'email'    => 'kurir.barat@ecorecycle.id',
                'password' => Hash::make('password'),
                'role'     => 'mitra_kurir',
            ],
            [
                'name'     => 'Kurir D - Surabaya Selatan',
                'email'    => 'kurir.selatan@ecorecycle.id',
                'password' => Hash::make('password'),
                'role'     => 'mitra_kurir',
            ],
            [
                'name'     => 'Kurir E - Surabaya Utara',
                'email'    => 'kurir.utara@ecorecycle.id',
                'password' => Hash::make('password'),
                'role'     => 'mitra_kurir',
            ],
        ];

        foreach ($kurirs as $kurir) {
            User::updateOrCreate(
                ['email' => $kurir['email']],
                $kurir
            );
        }
    }
}