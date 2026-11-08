<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = [
        'ship_to_different_address' => 'boolean',
        'shipping_address_data' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shippingZone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'wave' => 'Wave Sénégal (Paiement mobile)',
            'orange_money' => 'Orange Money Sénégal',
            default => 'Paiement en espèces à la livraison',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'confirmed' => 'Confirmée',
            'shipping' => 'En cours de livraison',
            'delivered' => 'Livrée',
            'cancelled' => 'Annulée',
            default => 'En attente de préparation',
        };
    }
}

