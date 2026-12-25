<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pickup extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'waste_type',
        'estimated_weight',
        'address',
        'notes',
        'status',
        'proposed_pickup_time',
        'reschedule_reason',
        'reschedule_requested_at',
        'reschedule_expires_at',
        'reschedule_by',
        'pickup_date',
        'is_recurring',
        'recurring_days',
        'skipped_dates',
        'completed_at',
        'is_late_completion',
        'late_completion_reason',
        ];

        protected $casts = [
        'proposed_pickup_time' => 'datetime',
        'reschedule_requested_at' => 'datetime',
        'reschedule_expires_at' => 'datetime',
        'pickup_date' => 'date',
        'is_recurring' => 'boolean',
        'recurring_days' => 'array',
        'skipped_dates' => 'array',
        ];

    public function user()
    {
        return $table = $this->belongsTo(User::class);
    }
}