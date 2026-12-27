<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
        {
            Schema::table('vouchers', function (Blueprint $table) {
                $table->foreignId('cafe_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
                $table->string('promo_label')->nullable()->after('discount_amount');
                $table->date('valid_until')->nullable()->after('promo_label');
            });
        }

        public function down(): void
        {
            Schema::table('vouchers', function (Blueprint $table) {
                $table->dropForeign(['cafe_id']);
                $table->dropColumn(['cafe_id', 'promo_label', 'valid_until']);
            });
        }
};
