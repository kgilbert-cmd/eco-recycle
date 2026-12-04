<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('vouchers', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Nama voucher (misal: Diskon Kopi Eco-Cup 50%)
        $table->text('description')->nullable();
        $table->integer('points_required'); // Jumlah poin yang dibutuhkan untuk tukar
        $table->integer('discount_amount'); // Nilai diskon (misal: Rp 5.000 atau 50%)
        $table->timestamps();
        });
    }
        /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
    
};
