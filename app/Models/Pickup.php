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
    ];

    // Relasi ke User (Warga yang mengajukan)
    public function user()
    {
        return $table = $this->belongsTo(User::class);
    }
}