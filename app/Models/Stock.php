<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'currency_id',
        'amount',
        'avg_cost',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
