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
    Schema::create('voucher_redemptions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Warga yang menukar
        $table->foreignId('voucher_id')->constrained()->onDelete('cascade');
        $table->string('redemption_code')->unique(); // Kode unik voucher (misal: ECO-982314)
        $table->enum('status', ['aktif', 'digunakan'])->default('aktif');
        $table->timestamp('used_at')->nullable(); // Waktu saat diklaim di Kafe
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher_redemptions');
    }
};
