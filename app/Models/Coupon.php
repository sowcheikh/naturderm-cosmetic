<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function calculateDiscount(int $subtotal): int
    {
        if (!$this->is_active || $subtotal < $this->min_order_amount) {
            return 0;
        }
        if ($this->type === 'percent') {
            return (int) round($subtotal * ($this->value / 100));
        }
        return min($this->value, $subtotal);
    }
}

