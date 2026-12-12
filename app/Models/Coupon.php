<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'usage_limit',
        'used_count',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'value' => 'float',
        'min_order_amount' => 'float',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function validateForSubtotal(float $subtotal): ?string
    {
        if (!$this->is_active) {
            return 'This promo code is currently inactive.';
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'This promo code has expired.';
        }

        if (!is_null($this->usage_limit) && $this->used_count >= $this->usage_limit) {
            return 'This promo code has reached its usage limit.';
        }

        if (!is_null($this->min_order_amount) && $subtotal < $this->min_order_amount) {
            return 'Minimum order of LKR ' . number_format($this->min_order_amount, 2) . ' required for this code.';
        }

        return null;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        $discount = $this->type === 'percent'
            ? ($subtotal * ($this->value / 100))
            : $this->value;

        return round(min($discount, $subtotal), 2);
    }
}