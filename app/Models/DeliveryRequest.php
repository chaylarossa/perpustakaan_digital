<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryRequest extends Model
{
    protected $fillable = [
        'borrowing_id',
        'user_id',
        'delivery_address',
        'phone_number',
        'delivery_speed',
        'delivery_cost',
        'base_cost',
        'express_cost',
        'delivery_notes',
        'status',
        'confirmed_at',
        'delivered_at',
    ];

    protected $casts = [
        'delivery_cost' => 'decimal:2',
        'base_cost' => 'decimal:2',
        'express_cost' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    /**
     * Get the borrowing that owns the delivery request.
     */
    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    /**
     * Get the user that owns the delivery request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calculate delivery cost based on speed
     */
    public function calculateCost(): void
    {
        $this->delivery_cost = $this->delivery_speed === 'express' 
            ? $this->express_cost 
            : $this->base_cost;
    }
}
