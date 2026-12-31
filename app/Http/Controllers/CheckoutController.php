<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingZone;
use App\Services\CartService;
use App\Services\WordPressSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function index()
    {
        $items = $this->cart->getItems();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('info', 'Votre panier est vide. Découvrez nos soins naturels avant de commander.');
        }

        $subtotal = $this->cart->subtotal();
        $discount = $this->cart->discountAmount();
        $coupon = $this->cart->activeCoupon();
        $shippingZones = ShippingZone::orderBy('sort_order')->get();
        $activeZone = $this->cart->activeShippingZone();
        $shippingCost = $this->cart->shippingCost();
        $total = $this->cart->total();
        $user = Auth::user();

        return view('pages.checkout', compact(
            'items',
            'subtotal',
            'discount',
            'coupon',
            'shippingZones',
            'activeZone',
            'shippingCost',
            'total',
            'user'
        ));
    }

    public function store(Request $request)
    {
        $items = $this->cart->getItems();
        if (empty($items)) {
            return redirect()->route('cart.index');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'phone' => 'required|string|max:40',
            'email' => 'required|email|max:150',
            'country' => 'required|string|max:80',
            'city' => 'required|string|max:80',
            'address_1' => 'required|string|max:255',
            'address_2' => 'nullable|string|max:255',
            'shipping_zone_id' => 'required|exists:shipping_zones,id',
            'payment_method' => 'required|in:cod,wave,orange_money',
            'ship_to_different_address' => 'nullable|boolean',
            'shipping_first_name' => 'nullable|string|max:80',
            'shipping_last_name' => 'nullable|string|max:80',
            'shipping_address_1' => 'nullable|string|max:255',
            'shipping_city' => 'nullable|string|max:80',
            'shipping_phone' => 'nullable|string|max:40',
            'order_notes' => 'nullable|string|max:1000',
        ]);

        $this->cart->setShippingZoneId((int) $validated['shipping_zone_id']);
        $zone = $this->cart->activeShippingZone();
        $subtotal = $this->cart->subtotal();
        $discount = $this->cart->discountAmount();
        $coupon = $this->cart->activeCoupon();
        $shippingCost = $zone ? $zone->price : 2000;
        $total = max(0, $subtotal - $discount) + $shippingCost;

        $orderNumber = 'ND-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => Auth::id(),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'country' => $validated['country'],
            'city' => $validated['city'],
            'address_1' => $validated['address_1'],
            'address_2' => $validated['address_2'] ?? null,
            'ship_to_different_address' => $request->boolean('ship_to_different_address'),
            'shipping_address_data' => $request->boolean('ship_to_different_address') ? [
                'first_name' => $validated['shipping_first_name'] ?? '',
                'last_name' => $validated['shipping_last_name'] ?? '',
                'address_1' => $validated['shipping_address_1'] ?? '',
                'city' => $validated['shipping_city'] ?? '',
                'phone' => $validated['shipping_phone'] ?? '',
            ] : null,
            'shipping_zone_id' => $zone?->id,
            'shipping_method_label' => $zone ? $zone->name : 'Livraison Dakar',
            'shipping_cost' => $shippingCost,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'coupon_code' => $coupon?->code,
            'total' => $total,
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
            'status' => 'confirmed',
            'order_notes' => $validated['order_notes'] ?? null,
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'product_image' => $item['image'],
                'variation_label' => $item['variation'],
                'unit_price' => $item['unit_price'],
                'quantity' => $item['quantity'],
                'line_total' => $item['line_total'],
            ]);
        }

        $this->cart->clear();

        $order->load('items.product', 'shippingZone');

        // Envoi de l'e-mail de confirmation au client avec naturderm2024@gmail.com et aevilsone@yahoo.fr en copie
        try {
            $ccAddresses = config('mail.order_cc', ['naturderm2024@gmail.com', 'aevilsone@yahoo.fr']);
            Mail::to($order->email)
                ->cc($ccAddresses)
                ->send(new OrderConfirmationMail($order));
        } catch (\Throwable $e) {
            Log::warning('Order confirmation email failed: ' . $e->getMessage(), [
                'order_number' => $order->order_number,
                'email' => $order->email,
            ]);
        }

        // Synchronise automatiquement la commande dans le back-office WooCommerce si les clés API sont configurées
        app(WordPressSyncService::class)->pushOrderToWooCommerce($order);

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->with('items', 'shippingZone')->firstOrFail();
        return view('pages.order-confirmation', compact('order'));
    }
}

