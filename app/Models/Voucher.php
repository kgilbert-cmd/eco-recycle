<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'cafe_id',
        'title',
        'description',
        'points_required',
        'discount_amount',
        'promo_label',
        'valid_until'
    ];

    protected $casts = [
        'valid_until' => 'date',
    ];

    public function redemptions()
    {
        return $this->hasMany(VoucherRedemption::class);
    }

    public function cafe()
    {
        return $this->belongsTo(User::class, 'cafe_id');
    }
}