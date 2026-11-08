<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\ShippingZone;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $cartKey = 'naturderm_cart';
    protected string $couponKey = 'naturderm_coupon';
    protected string $zoneKey = 'naturderm_shipping_zone_id';

    public function getItems(): array
    {
        return Session::get($this->cartKey, []);
    }

    public function add(int $productId, int $quantity = 1, ?string $variation = null): array
    {
        $product = Product::findOrFail($productId);
        $items = $this->getItems();

        $unitPrice = $product->price;
        if ($variation && !empty($product->attributes)) {
            foreach ($product->attributes as $attr) {
                if (!empty($attr['prices']) && isset($attr['prices'][$variation])) {
                    $unitPrice = (int) $attr['prices'][$variation];
                }
            }
        } elseif ($product->type === 'variable' && !$variation && !empty($product->attributes[0]['options'][0])) {
            $defaultOpt = $product->attributes[0]['options'][0];
            $variation = $product->attributes[0]['name'] . ' : ' . $defaultOpt;
            if (!empty($product->attributes[0]['prices'][$defaultOpt])) {
                $unitPrice = (int) $product->attributes[0]['prices'][$defaultOpt];
            }
        }

        $rowId = $productId . ($variation ? '_' . md5($variation) : '');

        if (isset($items[$rowId])) {
            $items[$rowId]['quantity'] += max(1, $quantity);
            $items[$rowId]['line_total'] = $items[$rowId]['quantity'] * $items[$rowId]['unit_price'];
        } else {
            $items[$rowId] = [
                'row_id' => $rowId,
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => $product->image,
                'variation' => $variation,
                'unit_price' => $unitPrice,
                'regular_price' => $product->regular_price,
                'quantity' => max(1, $quantity),
                'line_total' => max(1, $quantity) * $unitPrice,
            ];
        }

        Session::put($this->cartKey, $items);
        return $items[$rowId];
    }

    public function updateQuantity(string $rowId, int $quantity): void
    {
        $items = $this->getItems();
        if (!isset($items[$rowId])) {
            return;
        }
        if ($quantity <= 0) {
            unset($items[$rowId]);
        } else {
            $items[$rowId]['quantity'] = $quantity;
            $items[$rowId]['line_total'] = $quantity * $items[$rowId]['unit_price'];
        }
        Session::put($this->cartKey, $items);
    }

    public function remove(string $rowId): void
    {
        $items = $this->getItems();
        unset($items[$rowId]);
        Session::put($this->cartKey, $items);
    }

    public function clear(): void
    {
        Session::forget([$this->cartKey, $this->couponKey]);
    }

    public function count(): int
    {
        return array_sum(array_column($this->getItems(), 'quantity'));
    }

    public function subtotal(): int
    {
        return array_sum(array_column($this->getItems(), 'line_total'));
    }

    public function applyCoupon(string $code): array
    {
        $cleanCode = strtoupper(trim($code));
        $coupon = Coupon::where('code', $cleanCode)->where('is_active', true)->first();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Code promo introuvable ou expiré.'];
        }

        if ($this->subtotal() < $coupon->min_order_amount) {
            return [
                'success' => false,
                'message' => 'Ce code nécessite un montant minimum de ' . number_format($coupon->min_order_amount, 0, ',', ' ') . ' CFA.',
            ];
        }

        Session::put($this->couponKey, $coupon->code);
        return ['success' => true, 'message' => 'Code promo « ' . $coupon->code . ' » appliqué avec succès !'];
    }

    public function removeCoupon(): void
    {
        Session::forget($this->couponKey);
    }

    public function activeCoupon(): ?Coupon
    {
        $code = Session::get($this->couponKey);
        if (!$code) {
            return null;
        }
        return Coupon::where('code', $code)->where('is_active', true)->first();
    }

    public function discountAmount(): int
    {
        $coupon = $this->activeCoupon();
        if (!$coupon) {
            return 0;
        }
        return $coupon->calculateDiscount($this->subtotal());
    }

    public function getShippingZoneId(): int
    {
        $zoneId = Session::get($this->zoneKey);
        if ($zoneId && ShippingZone::where('id', $zoneId)->exists()) {
            return (int) $zoneId;
        }
        $defaultZone = ShippingZone::orderBy('sort_order')->first();
        return $defaultZone ? $defaultZone->id : 1;
    }

    public function setShippingZoneId(int $zoneId): void
    {
        if (ShippingZone::where('id', $zoneId)->exists()) {
            Session::put($this->zoneKey, $zoneId);
        }
    }

    public function activeShippingZone(): ?ShippingZone
    {
        return ShippingZone::find($this->getShippingZoneId()) ?? ShippingZone::orderBy('sort_order')->first();
    }

    public function shippingCost(): int
    {
        if ($this->count() === 0) {
            return 0;
        }
        $zone = $this->activeShippingZone();
        return $zone ? $zone->price : 2000;
    }

    public function total(): int
    {
        if ($this->count() === 0) {
            return 0;
        }
        return max(0, $this->subtotal() - $this->discountAmount()) + $this->shippingCost();
    }
}

