<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = [
        'on_sale' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'also_in_corps' => 'boolean',
        'skin_types' => 'array',
        'gallery' => 'array',
        'attributes' => 'array',
        'box_contents' => 'array',
        'average_rating' => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function formattedPrice(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' CFA';
    }

    public function formattedRegularPrice(): string
    {
        return number_format($this->regular_price, 0, ',', ' ') . ' CFA';
    }

    public function priceRangeLabel(): string
    {
        if ($this->type === 'variable' && !empty($this->attributes)) {
            foreach ($this->attributes as $attr) {
                if (!empty($attr['prices']) && count($attr['prices']) > 1) {
                    $min = min($attr['prices']);
                    $max = max($attr['prices']);
                    if ($min !== $max) {
                        return number_format($min, 0, ',', ' ') . ' – ' . number_format($max, 0, ',', ' ') . ' CFA';
                    }
                }
            }
        }
        return $this->formattedPrice();
    }

    public function discountPercentage(): ?int
    {
        if ($this->on_sale && $this->regular_price > $this->price) {
            return (int) round((($this->regular_price - $this->price) / $this->regular_price) * 100);
        }
        return null;
    }
}

