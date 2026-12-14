<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'transaction_type',
        'currency',
<<<<<<< HEAD
<<<<<<< HEAD
        'pecahan',
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
