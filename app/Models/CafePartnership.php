<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CafePartnership extends Model
{
    use HasFactory;

    protected $fillable = [
        'cafe_name',
        'pic_name',
        'email',
        'password',
        'whatsapp',
        'zone',
        'address',
        'promo_proposal',
        'status',
    ];
}