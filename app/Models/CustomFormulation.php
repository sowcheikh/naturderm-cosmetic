<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomFormulation extends Model
{
    protected $guarded = [];

    protected $casts = [
        'concerns' => 'array',
        'preferred_ingredients' => 'array',
        'desired_products' => 'array',
        'stopping_depigmentation' => 'boolean',
    ];
}

