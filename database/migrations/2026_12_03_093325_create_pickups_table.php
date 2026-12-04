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
        Schema::create('pickups', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke user (Warga) yang mengajukan
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('waste_type'); // Jenis sampah (misal: Plastik, Kertas, Logam)
        $table->decimal('estimated_weight', 8, 2); // Perkiraan berat (kg)
        $table->text('address'); // Alamat penjemputan
        $table->text('notes')->nullable(); // Catatan tambahan (opsional)
        $table->enum('status', ['pending', 'diproses', 'selesai', 'dibatalkan'])->default('pending');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pickups');
    }
};
