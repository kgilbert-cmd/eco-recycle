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
    Schema::table('pickups', function (Blueprint $table) {
        $table->dateTime('proposed_pickup_time')->nullable()->after('status');
        $table->string('reschedule_reason')->nullable()->after('proposed_pickup_time');
        $table->dateTime('reschedule_requested_at')->nullable()->after('reschedule_reason');
        $table->dateTime('reschedule_expires_at')->nullable()->after('reschedule_requested_at');
        $table->string('reschedule_by')->nullable()->after('reschedule_expires_at'); // 'kurir' atau 'customer'
    });
}

public function down(): void
{
    Schema::table('pickups', function (Blueprint $table) {
        $table->dropColumn([
            'proposed_pickup_time',
            'reschedule_reason',
            'reschedule_requested_at',
            'reschedule_expires_at',
            'reschedule_by',
        ]);
    });
}
};
