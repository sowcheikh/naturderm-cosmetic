<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_contact_required' => 'boolean',
    ];

    public function formattedPrice(): string
    {
        if ($this->is_contact_required) {
            return 'Sur devis (Nous contacter)';
        }
        return number_format($this->price, 0, ',', ' ') . ' CFA';
    }
}

