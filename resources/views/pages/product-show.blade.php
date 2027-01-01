@extends('layouts.app')

@section('title', $product->name . " - Natur'Derm Cosmetics")

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Breadcrumb -->
        <nav class="text-xs text-stone-500 mb-8 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="hover:text-brand-600">Accueil</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-brand-600">Boutique</a>
            <span>/</span>
            @if($product->section === 'box')
                <a href="{{ route('shop.box') }}" class="hover:text-brand-600">Nos Box</a>
            @elseif($product->section === 'corps')
                <a href="{{ route('shop.corps') }}" class="hover:text-brand-600">Corps</a>
            @else
                <a href="{{ route('shop.visage') }}" class="hover:text-brand-600">Visage</a>
            @endif
            <span>/</span>
            <span class="text-stone-900 font-semibold">{{ $product->name }}</span>
        </nav>

        <!-- Product Main Overview -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 bg-white rounded-[2rem] p-6 sm:p-10 border border-stone-200/80 shadow-sm">

            <!-- Left Column: Image & Gallery (6 cols) -->
            <div class="lg:col-span-6 space-y-4">
                <div class="relative rounded-3xl overflow-hidden bg-white border border-stone-100 p-3 sm:p-5 flex items-center justify-center min-h-[280px] sm:min-h-[420px]">
                    @if($product->on_sale)
                        <span class="absolute top-4 left-4 z-10 px-3.5 py-1.5 rounded-full bg-brand-600 text-white text-xs font-bold uppercase tracking-wider shadow-sm">
                            Promo {{ $product->discountPercentage() ? '-' . $product->discountPercentage() . '%' : '!' }}
                        </span>
                    @endif
                    <img id="main-product-image" src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full max-h-[520px] h-auto object-contain">
                </div>

                @if(!empty($product->gallery) && count($product->gallery) > 1)
                    <div class="flex items-center gap-3 overflow-x-auto pb-2">
                        @foreach($product->gallery as $imgUrl)
                            <button type="button"
                                    onclick="document.getElementById('main-product-image').src = '{{ $imgUrl }}'"
                                    class="w-20 h-20 rounded-2xl overflow-hidden bg-white p-1 border-2 border-stone-200 hover:border-brand-600 transition shrink-0 flex items-center justify-center">
                                <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Column: Purchase & Details (6 cols) -->
            <div class="lg:col-span-6 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <!-- Badges & Rating -->
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($product->skin_types ?? [] as $st)
                                <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-bold">{{ $st }}</span>
                            @endforeach
                            <span class="px-3 py-1 rounded-full bg-leaf-50 text-leaf-700 text-xs font-bold">100 % Naturel</span>
                        </div>
                        <a href="#avis-clients" class="flex items-center gap-1 text-xs font-bold text-amber-500 hover:underline">
                            <span>★★★★★</span>
                            <span class="text-stone-600">({{ $product->reviews->count() }} avis)</span>
                        </a>
                    </div>

                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">{{ $product->name }}</h1>

                    <!-- Price Display -->
                    <div class="flex items-baseline gap-3 pt-1">
                        @if($product->on_sale && $product->regular_price > $product->price)
                            <span class="text-lg text-stone-400 line-through">{{ $product->formattedRegularPrice() }}</span>
                            <span id="dynamic-price" class="font-serif text-3xl font-extrabold text-brand-600">{{ $product->formattedPrice() }}</span>
                        @else
                            <span id="dynamic-price" class="font-serif text-3xl font-extrabold text-brand-600">{{ $product->priceRangeLabel() }}</span>
                        @endif
                        <span class="text-xs font-semibold text-leaf-600 bg-leaf-50 px-2.5 py-1 rounded-full">✓ En stock</span>
                    </div>

                    <p class="text-sm sm:text-base text-stone-600 leading-relaxed pt-2">
                        {{ $product->short_description }}
                    </p>

                    <!-- Box Contents List (if Box product) -->
                    @if($product->type === 'box' && !empty($product->box_contents))
                        <div class="bg-cacao-50 rounded-2xl p-5 border border-brand-100">
                            <h3 class="font-serif text-base font-bold text-stone-900 mb-3">🎁 Contenu détaillé de votre Box :</h3>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-stone-700">
                                @foreach($product->box_contents as $line)
                                    <li class="flex items-center gap-2">
                                        <span class="text-brand-600 font-bold">•</span>
                                        <span>{{ $line }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Add to Cart Form -->
                    <form action="{{ route('cart.add') }}" method="POST" class="space-y-5 pt-4 border-t border-stone-100">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <!-- Variable Product Options -->
                        @if(!empty($product->attributes))
                            @foreach($product->attributes as $attr)
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">
                                        Choisir {{ $attr['name'] }} :
                                    </label>
                                    <div class="flex flex-wrap gap-2.5">
                                        @foreach($attr['options'] as $idx => $opt)
                                            @php
                                                $optPrice = $attr['prices'][$opt] ?? $product->price;
                                                $formattedOptPrice = number_format($optPrice, 0, ',', ' ') . ' CFA';
                                            @endphp
                                            <label class="cursor-pointer">
                                                <input type="radio"
                                                       name="variation"
                                                       value="{{ $opt }}"
                                                       {{ $idx === 0 ? 'checked' : '' }}
                                                       onchange="document.getElementById('dynamic-price').textContent = '{{ $formattedOptPrice }}'"
                                                       class="peer sr-only">
                                                <span class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border-2 border-stone-200 peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:text-brand-700 text-xs font-bold text-stone-700 transition">
                                                    <span>{{ $opt }}</span>
                                                    @if($optPrice != $product->price)
                                                        <span class="text-[11px] text-brand-600">({{ $formattedOptPrice }})</span>
                                                    @endif
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Quantity Selector -->
                            <div class="flex items-center h-[52px] border-2 border-stone-200 rounded-2xl bg-cacao-50 px-1.5 shrink-0">
                                <button type="button" onclick="const q = this.nextElementSibling; if(q.value > 1) q.value--;" class="px-2.5 h-full text-stone-600 hover:text-brand-600 font-bold text-lg cursor-pointer">−</button>
                                <input type="number" name="quantity" value="1" min="1" max="50" class="w-10 text-center bg-transparent font-bold text-sm text-stone-900 focus:outline-none">
                                <button type="button" onclick="const q = this.previousElementSibling; q.value++;" class="px-2.5 h-full text-stone-600 hover:text-brand-600 font-bold text-lg cursor-pointer">+</button>
                            </div>

                            <!-- Add to Cart Button -->
                            <button type="submit" class="flex-1 min-w-[170px] h-[52px] px-5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/20 transition flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                <span>Ajouter au panier</span>
                            </button>

                            <!-- Buy Now Direct Button -->
                            <button type="submit" name="buy_now" value="1" class="w-full sm:w-auto h-[52px] px-5 rounded-2xl bg-cacao-900 hover:bg-cacao-800 text-white font-bold text-sm transition flex items-center justify-center whitespace-nowrap cursor-pointer">
                                Commander direct →
                            </button>
                        </div>
                    </form>

                    <!-- Quick WhatsApp Order Link -->
                    <div class="pt-2">
                        <a href="https://wa.me/221784445051?text={{ urlencode('Bonjour Natur\'Derm ! Je souhaite commander le produit : ' . $product->name . ' (' . $product->formattedPrice() . ')') }}"
                           target="_blank" rel="noopener"
                           class="w-full py-3 px-4 rounded-2xl bg-[#25D366]/10 border border-[#25D366]/30 text-[#15803d] hover:bg-[#25D366] hover:text-white font-bold text-xs transition flex items-center justify-center gap-2">
                           <x-fab-whatsapp class="w-4 h-4 text-[#25D366] shrink-0" />
                            <span> Commander ou poser une question sur WhatsApp (+221 78 444 50 51)</span>
                        </a>
                    </div>
                </div>

                <!-- Key Specs Summary -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-stone-100 text-xs">
                    <div class="p-3 rounded-xl bg-cacao-50">
                        <span class="text-stone-400 block">Format / Poids</span>
                        <span class="font-bold text-stone-800">{{ $product->weight_volume ?: 'Format Standard' }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-cacao-50">
                        <span class="text-stone-400 block">Livraison Dakar</span>
                        <span class="font-bold text-stone-800">24h – 48h (Zones 1 à 8)</span>
                    </div>
                    <div class="p-3 rounded-xl bg-cacao-50">
                        <span class="text-stone-400 block">Paiement</span>
                        <span class="font-bold text-stone-800">À la livraison / Wave / OM</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Information Cards (Utilisation, Composition, Description) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
            <div class="bg-white p-7 rounded-3xl border border-stone-200/80 shadow-2xs">
                <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center font-bold mb-4">✨</div>
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-2">Conseils d’utilisation</h2>
                <p class="text-sm text-stone-600 leading-relaxed">{{ $product->usage_instructions }}</p>
            </div>

            <div class="bg-white p-7 rounded-3xl border border-stone-200/80 shadow-2xs">
                <div class="w-10 h-10 rounded-2xl bg-leaf-50 text-leaf-600 flex items-center justify-center font-bold mb-4">🌿</div>
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-2">Composition Naturelle</h2>
                <p class="text-sm text-stone-600 leading-relaxed">{{ $product->composition }}</p>
            </div>

            <div class="bg-white p-7 rounded-3xl border border-stone-200/80 shadow-2xs">
                <div class="w-10 h-10 rounded-2xl bg-cacao-100 text-cacao-800 flex items-center justify-center font-bold mb-4">👩‍⚕️</div>
                <h2 class="font-serif text-xl font-bold text-stone-900 mb-2">Engagement Pharmacienne</h2>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Formulé au laboratoire Natur’Derm à Dakar sans hydroquinone, sans corticoïdes, sans parabens et sans actifs éclaircissants. Respecte la mélanine naturelle.
                </p>
            </div>
        </div>

        <!-- Customer Reviews Section -->
        <section id="avis-clients" class="mt-14 bg-white rounded-3xl p-8 sm:p-10 border border-stone-200/80">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Existing Reviews -->
                <div class="lg:col-span-7 space-y-6">
                    <h2 class="font-serif text-2xl font-bold text-stone-900">
                        Avis Clients ({{ $product->reviews->count() }})
                    </h2>

                    @forelse($product->reviews as $rev)
                        <div class="p-5 rounded-2xl bg-cacao-50 border border-stone-100 space-y-2">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-sm text-stone-900">{{ $rev->author_name }}</span>
                                    <span class="text-xs text-brand-600 ml-2">{{ $rev->author_role }}</span>
                                </div>
                                <span class="text-amber-400 text-sm">
                                    @for($i = 0; $i < $rev->rating; $i++) ★ @endfor
                                </span>
                            </div>
                            <p class="text-sm text-stone-700 leading-relaxed">{{ $rev->comment }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-500 italic">Il n’y a pas encore d’avis sur ce soin. Soyez la première à donner votre avis !</p>
                    @endforelse
                </div>

                <!-- Leave a Review Form -->
                <div class="lg:col-span-5 bg-cacao-50 p-6 sm:p-7 rounded-3xl border border-stone-200/60">
                    <h3 class="font-serif text-xl font-bold text-stone-900 mb-1">Donner votre avis</h3>
                    <p class="text-xs text-stone-500 mb-5">Votre adresse e-mail ne sera pas publiée. Les champs obligatoires sont indiqués avec *</p>

                    <form action="{{ route('product.review.store', $product->slug) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Votre note *</label>
                            <select name="rating" class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
                                <option value="5">★★★★★ — Excellent (5/5)</option>
                                <option value="4">★★★★☆ — Très bien (4/5)</option>
                                <option value="3">★★★☆☆ — Moyen (3/5)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Votre avis *</label>
                            <textarea name="comment" rows="3" required placeholder="Partagez votre expérience avec ce soin Natur'Derm..." class="w-full rounded-xl border border-stone-200 bg-white p-3.5 text-sm"></textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1">Nom *</label>
                                <input type="text" name="author_name" required class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1">E-mail *</label>
                                <input type="email" name="author_email" required class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs transition cursor-pointer">
                            Publier mon avis
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Related Products ("Produits similaires") -->
        @if($relatedProducts->count() > 0)
            <section class="mt-16">
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mb-8">Produits similaires</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $rel)
                        <x-product-card :product="$rel" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

@endsection

