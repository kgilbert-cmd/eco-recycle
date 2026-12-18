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
        Schema::create('cafe_partnerships', function (Blueprint $table) {
            $table->id();
            $table->string('cafe_name');
            $table->string('pic_name');
            $table->string('email')->unique();
            $table->string('whatsapp');
            $table->string('zone')->default('Surabaya');
            $table->text('address');
            $table->string('promo_proposal')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cafe_partnerships');
    }
};
