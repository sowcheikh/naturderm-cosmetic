@props(['product'])

<div class="group bg-white rounded-3xl border border-stone-200/80 hover:border-brand-300 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden relative">
    <!-- Badges -->
    <div class="absolute top-3.5 left-3.5 z-10 flex flex-col gap-1.5">
        @if($product->on_sale)
            <span class="px-3 py-1 rounded-full bg-brand-600 text-white text-[11px] font-bold tracking-wide uppercase shadow-xs">
                Promo {{ $product->discountPercentage() ? '-' . $product->discountPercentage() . '%' : '!' }}
            </span>
        @endif
        @if($product->is_bestseller)
            <span class="px-3 py-1 rounded-full bg-cacao-900/90 text-amber-200 text-[11px] font-bold tracking-wide uppercase shadow-xs">
                ★ Best-seller
            </span>
        @endif
        @if($product->type === 'box')
            <span class="px-3 py-1 rounded-full bg-leaf-600 text-white text-[11px] font-bold tracking-wide uppercase shadow-xs">
                Coffret Routine
            </span>
        @endif
    </div>

    <!-- Product Image (Affichage complet sans rognage sur mobile & ordinateur) -->
    <a href="{{ route('product.show', $product->slug) }}" class="relative aspect-square bg-white p-3 overflow-hidden flex items-center justify-center border-b border-stone-100">
        <img src="{{ $product->image }}"
             alt="{{ $product->name }}"
             loading="lazy"
             class="w-full h-full object-contain object-center group-hover:scale-105 transition-transform duration-500">
    </a>

    <!-- Product Details -->
    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            <!-- Skin types / Category pill -->
            <div class="flex flex-wrap items-center gap-1.5 mb-2">
                @if(!empty($product->skin_types))
                    <span class="text-xs font-semibold text-brand-600 bg-brand-50 px-2.5 py-0.5 rounded-full">
                        {{ $product->skin_types[0] }}
                    </span>
                @endif
                @if($product->weight_volume)
                    <span class="text-xs text-stone-500 font-medium">• {{ $product->weight_volume }}</span>
                @endif
            </div>

            <!-- Title -->
            <h3 class="font-serif text-lg font-bold text-stone-900 group-hover:text-brand-600 transition line-clamp-2">
                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>

            <!-- Short description -->
            <p class="text-sm text-stone-600 mt-1.5 line-clamp-2 leading-relaxed">
                {{ $product->short_description }}
            </p>
        </div>

        <div class="mt-4 pt-3.5 border-t border-stone-100">
            <!-- Price & Rating -->
            <div class="flex items-baseline justify-between mb-3">
                <div>
                    @if($product->on_sale && $product->regular_price > $product->price)
                        <span class="text-xs text-stone-400 line-through mr-1.5">{{ $product->formattedRegularPrice() }}</span>
                        <span class="text-lg font-extrabold text-brand-600">{{ $product->formattedPrice() }}</span>
                    @else
                        <span class="text-lg font-extrabold text-stone-900">{{ $product->priceRangeLabel() }}</span>
                    @endif
                </div>
                <div class="flex items-center gap-0.5 text-amber-400 text-xs" title="Note 5/5">
                    <span>★</span>
                    <span class="text-stone-600 font-semibold">{{ number_format($product->average_rating, 1) }}</span>
                </div>
            </div>

            <!-- Add to Cart or Choose Options -->
            @if($product->type === 'variable')
                <a href="{{ route('product.show', $product->slug) }}"
                   class="w-full py-2.5 px-4 rounded-xl bg-cacao-100 hover:bg-brand-600 text-cacao-900 hover:text-white font-bold text-xs transition flex items-center justify-center gap-2">
                    <span>Choix des options</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @else
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Ajouter au panier</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

