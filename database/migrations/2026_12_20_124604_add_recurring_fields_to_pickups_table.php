<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickups', function (Blueprint $table) {
            $table->date('pickup_date')->nullable()->after('address');
            $table->boolean('is_recurring')->default(false)->after('pickup_date');
            // null = setiap hari, array angka Carbon isoWeekday (1=Senin ... 7=Minggu)
            $table->json('recurring_days')->nullable()->after('is_recurring');
            // Daftar tanggal libur/skip: ["2026-12-22", "2026-12-25"]
            $table->json('skipped_dates')->nullable()->after('recurring_days');
        });
    }

    public function down(): void
    {
        Schema::table('pickups', function (Blueprint $table) {
            $table->dropColumn(['pickup_date', 'is_recurring', 'recurring_days', 'skipped_dates']);
        });
    }
};
