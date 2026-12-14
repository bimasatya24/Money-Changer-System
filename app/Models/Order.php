<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'pickup_location',
        'transaction_type',
        'currency',
        'amount',
<<<<<<< HEAD
<<<<<<< HEAD
        'status',
        'picked_up_at',
        'confirmed_by',
        'admin_notes',
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    ];

    protected $casts = [
        'amount' => 'decimal:2',
<<<<<<< HEAD
<<<<<<< HEAD
        'picked_up_at' => 'datetime',
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

<<<<<<< HEAD
<<<<<<< HEAD
    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
