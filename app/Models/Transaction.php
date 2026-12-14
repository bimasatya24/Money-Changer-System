<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_no',
        'user_id',
        'currency_id',
        'type',
        'amount',
        'amount_remaining',
        'is_adjustment',
        'rate',
        'total_idr',
        'profit',
        'payment_method',
        'payment_status',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
