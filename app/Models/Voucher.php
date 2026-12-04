<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'points_required',
        'discount_amount',
    ];

    public function redemptions()
    {
        return $this->hasMany(VoucherRedemption::class);
    }
}