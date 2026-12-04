<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        Voucher::create([
            'title' => 'Diskon Kopi Eco-Cup Rp 5.000',
            'description' => 'Potongan harga Rp 5.000 untuk setiap pembelian minuman dengan membawa Eco-Cup di Kafe Mitra.',
            'points_required' => 200,
            'discount_amount' => 5000,
        ]);

        Voucher::create([
            'title' => 'Diskon Kopi Eco-Cup Rp 10.000',
            'description' => 'Potongan harga Rp 10.000 untuk transaksi minuman menggunakan Eco-Cup.',
            'points_required' => 400,
            'discount_amount' => 10000,
        ]);
    }
}