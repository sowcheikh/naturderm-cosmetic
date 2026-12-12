@extends('layouts.app')

@section('title', "Panier - Natur'Derm Cosmetics")

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mb-8">Votre Panier Natur’Derm</h1>

        @if(count($items) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                <!-- Cart Items & Coupon (7 cols) -->
                <div class="lg:col-span-7 space-y-6">
                    <form action="{{ route('cart.update') }}" method="POST" class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/80 shadow-xs">
                        @csrf
                        <div class="divide-y divide-stone-100">
                            @foreach($items as $item)
                                <div class="py-5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 rounded-2xl object-contain p-1 border border-stone-100 bg-white shrink-0">
                                        <div>
                                            <a href="{{ route('product.show', $item['slug']) }}" class="font-serif text-lg font-bold text-stone-900 hover:text-brand-600">
                                                {{ $item['name'] }}
                                            </a>
                                            @if(!empty($item['variation']))
                                                <p class="text-xs font-bold text-brand-600 mt-0.5">Option : {{ $item['variation'] }}</p>
                                            @endif
                                            <p class="text-xs text-stone-500 mt-1">Prix unitaire : {{ number_format($item['unit_price'], 0, ',', ' ') }} CFA</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between sm:justify-end gap-5">
                                        <div class="flex items-center border border-stone-200 rounded-xl bg-cacao-50 px-2">
                                            <button type="button" onclick="const q = this.nextElementSibling; if(q.value > 1) q.value--;" class="px-2.5 py-1.5 text-stone-600 font-bold">−</button>
                                            <input type="number" name="quantities[{{ $item['row_id'] }}]" value="{{ $item['quantity'] }}" min="0" max="50" class="w-10 text-center bg-transparent font-bold text-xs text-stone-900 focus:outline-none">
                                            <button type="button" onclick="const q = this.previousElementSibling; q.value++;" class="px-2.5 py-1.5 text-stone-600 font-bold">+</button>
                                        </div>

                                        <div class="text-right min-w-[95px]">
                                            <p class="font-bold text-sm text-stone-900">{{ number_format($item['line_total'], 0, ',', ' ') }} CFA</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 pt-5 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3">
                            <a href="{{ route('shop.index') }}" class="text-xs font-bold text-stone-600 hover:text-brand-600">
                                ← Continuer mes achats
                            </a>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cacao-100 hover:bg-cacao-200 text-cacao-900 text-xs font-bold transition cursor-pointer">
                                Mettre à jour le panier
                            </button>
                        </div>
                    </form>

                    <!-- Coupon Code Box -->
                    <div class="bg-white rounded-3xl p-6 border border-stone-200/80 shadow-xs">
                        <h3 class="font-serif text-lg font-bold text-stone-900 mb-1">Avez-vous un code promo ?</h3>
                        <p class="text-xs text-stone-500 mb-3">Astuce : utilisez <strong>BIENVENUE10</strong> (-10%), <strong>NATURDERM15</strong> (-15% dès 25 000 CFA) ou <strong>CACAO2000</strong> (-2 000 CFA).</p>

                        @if($coupon)
                            <div class="flex items-center justify-between p-3.5 rounded-2xl bg-leaf-50 border border-leaf-500/30">
                                <span class="text-xs font-bold text-leaf-700">✓ Code actif : {{ $coupon->code }} (−{{ number_format($discount, 0, ',', ' ') }} CFA)</span>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Retirer</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="text" name="coupon_code" placeholder="Saisir le code promo..." required class="flex-1 rounded-xl border border-stone-200 px-4 py-2.5 text-sm uppercase focus:border-brand-600 focus:outline-none">
                                <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition cursor-pointer">
                                    Appliquer le code promo
                                </button>
                            </form>
                            @error('coupon_code')
                                <p class="text-xs text-rose-600 font-semibold mt-2">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>
                </div>

                <!-- Totals & Dakar Shipping Zones (5 cols) -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/80 shadow-sm space-y-6 sticky top-28">
                        <h2 class="font-serif text-2xl font-bold text-stone-900">Total panier</h2>

                        <div class="space-y-3 text-sm border-b border-stone-100 pb-5">
                            <div class="flex justify-between">
                                <span class="text-stone-600">Sous-total</span>
                                <span class="font-bold text-stone-900">{{ number_format($subtotal, 0, ',', ' ') }} CFA</span>
                            </div>
                            @if($discount > 0)
                                <div class="flex justify-between text-leaf-700 font-semibold">
                                    <span>Remise ({{ $coupon?->code }})</span>
                                    <span>−{{ number_format($discount, 0, ',', ' ') }} CFA</span>
                                </div>
                            @endif
                        </div>

                        <!-- Shipping Zones Selector (Exact 8 Dakar Zones) -->
                        <form action="{{ route('cart.zone') }}" method="POST" class="space-y-3">
                            @csrf
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">
                                Expédition à Dakar & Banlieue (Choisissez votre zone) :
                            </label>
                            <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                                @foreach($shippingZones as $zone)
                                    <label class="flex items-start justify-between gap-3 p-3 rounded-2xl border cursor-pointer transition {{ $activeZone?->id === $zone->id ? 'border-brand-600 bg-brand-50/60' : 'border-stone-200 hover:bg-cacao-50' }}">
                                        <div class="flex items-start gap-2.5">
                                            <input type="radio"
                                                   name="shipping_zone_id"
                                                   value="{{ $zone->id }}"
                                                   {{ $activeZone?->id === $zone->id ? 'checked' : '' }}
                                                   onchange="this.form.submit()"
                                                   class="mt-1 text-brand-600 focus:ring-brand-600">
                                            <div>
                                                <p class="text-xs font-bold text-stone-900">{{ $zone->name }}</p>
                                                <p class="text-[11px] text-stone-500 leading-snug mt-0.5">{{ $zone->neighborhoods }}</p>
                                            </div>
                                        </div>
                                        <span class="text-xs font-extrabold text-brand-600 shrink-0">{{ number_format($zone->price, 0, ',', ' ') }} CFA</span>
                                    </label>
                                @endforeach
                            </div>
                        </form>

                        <div class="pt-4 border-t border-stone-200 flex items-baseline justify-between">
                            <span class="font-serif text-xl font-bold text-stone-900">Total TTC</span>
                            <span class="font-serif text-3xl font-extrabold text-brand-600">{{ number_format($total, 0, ',', ' ') }} CFA</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="w-full py-4 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
                            <span>Valider la commande</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>

            </div>
        @else
            <div class="bg-white rounded-3xl p-14 text-center border border-stone-200/80 max-w-2xl mx-auto">
                <div class="w-16 h-16 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center mx-auto mb-4 text-2xl">🛍️</div>
                <h2 class="font-serif text-2xl font-bold text-stone-900">Votre panier est actuellement vide</h2>
                <p class="text-sm text-stone-500 mt-2 mb-6">Explorez notre boutique pour découvrir nos savons, crèmes visage, laits au beurre de cacao et Box routines.</p>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-brand-600 text-white font-bold text-sm hover:bg-brand-700 transition">
                    Retour à la boutique
                </a>
            </div>
        @endif
    </div>

@endsection

