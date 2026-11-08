<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ShippingZone;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function index()
    {
        $items = $this->cart->getItems();
        $subtotal = $this->cart->subtotal();
        $discount = $this->cart->discountAmount();
        $coupon = $this->cart->activeCoupon();
        $shippingZones = ShippingZone::orderBy('sort_order')->get();
        $activeZone = $this->cart->activeShippingZone();
        $shippingCost = $this->cart->shippingCost();
        $total = $this->cart->total();
        $suggestedProducts = Product::where('is_bestseller', true)->inRandomOrder()->take(4)->get();

        return view('pages.cart', compact(
            'items',
            'subtotal',
            'discount',
            'coupon',
            'shippingZones',
            'activeZone',
            'shippingCost',
            'total',
            'suggestedProducts'
        ));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:50',
            'variation' => 'nullable|string|max:120',
        ]);

        $item = $this->cart->add(
            (int) $request->input('product_id'),
            (int) $request->input('quantity', 1),
            $request->input('variation')
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => '« ' . $item['name'] . ' » a été ajouté à votre panier.',
                'cart_count' => $this->cart->count(),
                'subtotal' => number_format($this->cart->subtotal(), 0, ',', ' ') . ' CFA',
            ]);
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('cart_success', '« ' . $item['name'] . ' » a été ajouté à votre panier.');
    }

    public function update(Request $request)
    {
        $quantities = $request->input('quantities', []);
        foreach ($quantities as $rowId => $qty) {
            $this->cart->updateQuantity((string) $rowId, (int) $qty);
        }

        if ($request->filled('shipping_zone_id')) {
            $this->cart->setShippingZoneId((int) $request->input('shipping_zone_id'));
        }

        return redirect()->route('cart.index')->with('success', 'Votre panier a été mis à jour.');
    }

    public function updateZone(Request $request)
    {
        $request->validate(['shipping_zone_id' => 'required|exists:shipping_zones,id']);
        $this->cart->setShippingZoneId((int) $request->input('shipping_zone_id'));
        return back()->with('success', 'Zone de livraison mise à jour.');
    }

    public function remove(string $rowId)
    {
        $this->cart->remove($rowId);
        return back()->with('success', 'Article retiré du panier.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string|max:50']);
        $result = $this->cart->applyCoupon($request->input('coupon_code'));

        if (!$result['success']) {
            return back()->withErrors(['coupon_code' => $result['message']]);
        }

        return back()->with('success', $result['message']);
    }

    public function removeCoupon()
    {
        $this->cart->removeCoupon();
        return back()->with('success', 'Code promo retiré.');
    }
}

