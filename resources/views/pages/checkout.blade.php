@extends('layouts.app')

@section('title', "Commander - Validation de commande | Natur'Derm")

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <nav class="text-xs text-stone-500 mb-4">
            <a href="{{ route('cart.index') }}" class="hover:text-brand-600">← Retour au panier</a>
        </nav>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mb-6">Finaliser votre commande</h1>

        <!-- Case Code Promo directement accessible sur la page Commander -->
        <div class="mb-8 bg-white rounded-2xl p-5 border border-brand-200/80 shadow-2xs">
            @if($coupon)
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="text-sm font-bold text-leaf-700">✓ Code promo appliqué : {{ $coupon->code }} (−{{ number_format($discount, 0, ',', ' ') }} CFA)</span>
                    <form action="{{ route('cart.coupon.remove') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Retirer le code</button>
                    </form>
                </div>
            @else
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-stone-900">Avez-vous un code promo ?</p>
                        <p class="text-xs text-stone-500">Appliquez votre code promotionnel avant de valider la commande.</p>
                    </div>
                    <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2 w-full sm:w-auto sm:min-w-[340px]">
                        @csrf
                        <input type="text" name="coupon_code" placeholder="Saisir votre code promo..." required class="flex-1 rounded-xl border border-stone-200 px-4 py-2.5 text-sm uppercase focus:border-brand-600 focus:outline-none">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition cursor-pointer shrink-0">
                            Appliquer
                        </button>
                    </form>
                </div>
                @error('coupon_code')
                    <p class="text-xs text-rose-600 font-semibold mt-2">{{ $message }}</p>
                @enderror
            @endif
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            @csrf

            <!-- Left Column: Billing & Shipping Address (7 cols) -->
            <div class="lg:col-span-7 space-y-8">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/80 shadow-xs space-y-5">
                    <h2 class="font-serif text-2xl font-bold text-stone-900">Détails de facturation & livraison</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Prénom *</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $user ? Str::before($user->name, ' ') : '') }}" required class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Nom *</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $user ? Str::after($user->name, ' ') : '') }}" required class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Pays / région *</label>
                            <select name="country" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm bg-white focus:border-brand-600 focus:outline-none">
                                <option value="Sénégal" selected>🇸🇳 Sénégal</option>
                                <option value="Côte d'Ivoire">🇨🇮 Côte d’Ivoire</option>
                                <option value="Mali">🇲🇱 Mali</option>
                                <option value="France">🇫🇷 France</option>
                                <option value="Autre">Autre pays</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Ville *</label>
                            <input type="text" name="city" value="{{ old('city', $user?->city ?? 'Dakar') }}" required class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Quartier, numéro de voie et nom de la rue *</label>
                        <input type="text" name="address_1" value="{{ old('address_1', $user?->address) }}" required placeholder="Ex: Mermoz Pyrotechnie, Villa 24 près de la pharmacie..." class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Bâtiment, appartement, point de repère (facultatif)</label>
                        <input type="text" name="address_2" value="{{ old('address_2') }}" placeholder="Ex: 2ème étage, à côté de..." class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Téléphone / WhatsApp *</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user?->phone) }}" required placeholder="+221 77 ..." class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">E-mail *</label>
                            <input type="email" name="email" value="{{ old('email', $user?->email) }}" required placeholder="votre@email.com" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                    </div>

                    <!-- Ship to different address toggle -->
                    <div class="pt-3 border-t border-stone-100">
                        <label class="flex items-center gap-2.5 text-sm font-bold text-stone-800 cursor-pointer">
                            <input type="checkbox" name="ship_to_different_address" value="1" onchange="document.getElementById('alt-shipping-fields').classList.toggle('hidden')" class="rounded text-brand-600">
                            <span>Expédier à une adresse différente ?</span>
                        </label>

                        <div id="alt-shipping-fields" class="hidden mt-4 p-4 rounded-2xl bg-cacao-50 space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="text" name="shipping_first_name" placeholder="Prénom du destinataire" class="rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
                                <input type="text" name="shipping_last_name" placeholder="Nom du destinataire" class="rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
                            </div>
                            <input type="text" name="shipping_address_1" placeholder="Adresse complète et point de repère" class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="text" name="shipping_city" placeholder="Ville / Quartier" class="rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
                                <input type="tel" name="shipping_phone" placeholder="Téléphone du destinataire" class="rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Notes de commande (facultatif)</label>
                        <textarea name="order_notes" rows="2" placeholder="Commentaires concernant votre commande, ex. : consignes ou créneau horaire de livraison." class="w-full rounded-xl border border-stone-200 p-3.5 text-sm focus:border-brand-600 focus:outline-none"></textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Review, Shipping Zone & Payment Method (5 cols) -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/80 shadow-md space-y-6 sticky top-28">
                    <h2 class="font-serif text-2xl font-bold text-stone-900">Votre commande</h2>

                    <!-- Order Items Summary -->
                    <div class="divide-y divide-stone-100 text-sm">
                        @foreach($items as $item)
                            <div class="py-3 flex justify-between gap-4">
                                <div>
                                    <span class="font-bold text-stone-800">{{ $item['name'] }}</span>
                                    <span class="text-xs text-stone-500"> × {{ $item['quantity'] }}</span>
                                    @if(!empty($item['variation']))
                                        <span class="block text-xs text-brand-600">{{ $item['variation'] }}</span>
                                    @endif
                                </div>
                                <span class="font-bold text-stone-900 shrink-0">{{ number_format($item['line_total'], 0, ',', ' ') }} CFA</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Zone de livraison -->
                    <div class="pt-4 border-t border-stone-100 space-y-2.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Zone de livraison (Dakar & Banlieue) *</label>
                        <select name="shipping_zone_id"
                                onchange="const price = parseInt(this.options[this.selectedIndex].dataset.price); const sub = {{ max(0, $subtotal - $discount) }}; document.getElementById('chk-ship-cost').textContent = price.toLocaleString('fr-FR') + ' CFA'; document.getElementById('chk-total').textContent = (sub + price).toLocaleString('fr-FR') + ' CFA';"
                                class="w-full rounded-xl border-2 border-brand-200 bg-cacao-50 px-3.5 py-3 text-xs font-bold text-stone-900 focus:border-brand-600 focus:outline-none">
                            @foreach($shippingZones as $zone)
                                <option value="{{ $zone->id }}" data-price="{{ $zone->price }}" {{ $activeZone?->id === $zone->id ? 'selected' : '' }}>
                                    {{ $zone->name }} — {{ number_format($zone->price, 0, ',', ' ') }} CFA
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Totals -->
                    <div class="space-y-2 pt-3 border-t border-stone-100 text-sm">
                        <div class="flex justify-between">
                            <span class="text-stone-600">Sous-total</span>
                            <span class="font-bold">{{ number_format($subtotal, 0, ',', ' ') }} CFA</span>
                        </div>
                        @if($discount > 0)
                            <div class="flex justify-between text-leaf-700 font-bold">
                                <span>Code promo ({{ $coupon?->code }})</span>
                                <span>−{{ number_format($discount, 0, ',', ' ') }} CFA</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-stone-600">Frais d’expédition</span>
                            <span id="chk-ship-cost" class="font-bold text-stone-900">{{ number_format($shippingCost, 0, ',', ' ') }} CFA</span>
                        </div>
                        <div class="flex justify-between items-baseline pt-3 border-t border-stone-200">
                            <span class="font-serif text-lg font-bold text-stone-900">Total à payer</span>
                            <span id="chk-total" class="font-serif text-2xl font-extrabold text-brand-600">{{ number_format($total, 0, ',', ' ') }} CFA</span>
                        </div>
                    </div>

                    <!-- Payment Methods (Paiement à la livraison + Wave + Orange Money) -->
                    <div class="space-y-3 pt-3 border-t border-stone-100">
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">Mode de paiement *</label>

                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border-2 border-brand-600 bg-brand-50/40 cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" checked class="mt-1 text-brand-600">
                            <div>
                                <p class="text-xs font-bold text-stone-900">Paiement à la livraison (Espèces)</p>
                                <p class="text-[11px] text-stone-600 mt-0.5">Payer en argent comptant directement au livreur à la réception de votre colis.</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-stone-200 hover:border-brand-300 cursor-pointer">
                            <input type="radio" name="payment_method" value="wave" class="mt-1.5 text-brand-600 shrink-0">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('images/paiements/wave.webp') }}" alt="Wave Sénégal" class="w-6 h-6 rounded-md object-contain shrink-0">
                                    <p class="text-xs font-bold text-stone-900">Wave Sénégal (+221 78 444 50 51)</p>
                                </div>
                                <p class="text-[11px] text-stone-600 mt-0.5">Payez par transfert Wave à la confirmation ou à la livraison.</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border border-stone-200 hover:border-brand-300 cursor-pointer">
                            <input type="radio" name="payment_method" value="orange_money" class="mt-1.5 text-brand-600 shrink-0">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('images/paiements/orange-money-pro.png') }}" alt="Orange Money Sénégal" class="w-6 h-6 rounded-md object-contain shrink-0">
                                    <p class="text-xs font-bold text-stone-900">Orange Money Sénégal (+221 78 444 50 51)</p>
                                </div>
                                <p class="text-[11px] text-stone-600 mt-0.5">Règlement mobile rapide par Orange Money.</p>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-4 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition cursor-pointer">
                        Commander ({{ number_format($total, 0, ',', ' ') }} CFA)
                    </button>
                </div>
            </div>

        </form>
    </div>

@endsection

