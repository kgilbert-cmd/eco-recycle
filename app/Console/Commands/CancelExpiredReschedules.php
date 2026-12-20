<?php

namespace App\Console\Commands;

use App\Models\Pickup;
use Illuminate\Console\Command;

class CancelExpiredReschedules extends Command
{
    protected $signature = 'pickups:cancel-expired-reschedules';
    protected $description = 'Membatalkan penjemputan yang tidak direspons customer dalam 24 jam setelah reschedule';

    public function handle()
    {
        $count = Pickup::where('status', 'menunggu_konfirmasi_reschedule')
            ->whereNotNull('reschedule_expires_at')
            ->where('reschedule_expires_at', '<=', now())
            ->update([
                'status' => 'dibatalkan',
                'reschedule_reason' => 'Otomatis dibatalkan (tidak ada respons customer dalam 24 jam)',
            ]);

        $this->info("{$count} penjemputan dibatalkan otomatis.");
    }
}