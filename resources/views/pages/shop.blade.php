@extends('layouts.app')

@section('title', "Boutique - Natur'Derm | Nos 54 Soins Cosmétiques Naturels & Box")

@section('content')

    <!-- Header Banner -->
    <section class="bg-gradient-to-r from-brand-50 via-cacao-100 to-brand-50 py-12 border-b border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <nav class="text-xs text-stone-500 mb-2">
                        <a href="{{ route('home') }}" class="hover:text-brand-600">Accueil</a> / <span class="text-stone-800 font-semibold">Boutique</span>
                    </nav>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">Votre Boutique Natur’Derm</h1>
                    <p class="text-sm sm:text-base text-stone-600 mt-1">
                        Découvrez nos {{ $totalCount }} soins naturels formulés à Dakar : Visage, Corps, Eaux Florales, Huiles Vierges & Box Routines.
                    </p>
                </div>

                <!-- Quick Filter Pills -->
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('shop.index') }}" class="px-4 py-2 rounded-full text-xs font-bold transition {{ !request('section') && !request('promo') ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-stone-700 border border-stone-200 hover:border-brand-400' }}">
                        Tous ({{ $totalCount }})
                    </a>
                    <a href="{{ route('shop.index', ['section' => 'visage']) }}" class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('section') === 'visage' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-stone-700 border border-stone-200 hover:border-brand-400' }}">
                        Visage (32)
                    </a>
                    <a href="{{ route('shop.index', ['section' => 'corps']) }}" class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('section') === 'corps' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-stone-700 border border-stone-200 hover:border-brand-400' }}">
                        Corps (21)
                    </a>
                    <a href="{{ route('shop.index', ['section' => 'box']) }}" class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('section') === 'box' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-stone-700 border border-stone-200 hover:border-brand-400' }}">
                        Box Routines (9)
                    </a>
                    <a href="{{ route('shop.index', ['promo' => 1]) }}" class="px-4 py-2 rounded-full text-xs font-bold transition {{ request('promo') ? 'bg-brand-600 text-white shadow-xs' : 'bg-white text-brand-600 border border-brand-200 hover:bg-brand-50' }}">
                        🔥 Promotions (11)
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Sidebar Filters (Left 3 cols) -->
            <aside class="lg:col-span-3 space-y-8">
                <!-- Search Box -->
                <div class="bg-white p-5 rounded-3xl border border-stone-200/80 shadow-2xs">
                    <h3 class="font-serif text-base font-bold text-stone-900 mb-3">Rechercher un soin</h3>
                    <form action="{{ route('shop.index') }}" method="GET" class="space-y-2">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Ex: Cacao, Papaye, Neem..."
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-brand-600">
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 transition">
                            Filtrer
                        </button>
                    </form>
                </div>

                <!-- Categories Filter -->
                <div class="bg-white p-5 rounded-3xl border border-stone-200/80 shadow-2xs">
                    <h3 class="font-serif text-base font-bold text-stone-900 mb-3">Catégories de soins</h3>
                    <ul class="space-y-1.5 text-sm">
                        <li>
                            <a href="{{ route('shop.index', ['categorie' => 'nettoyants']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('categorie') === 'nettoyants' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Nettoyants & Savons</span>
                                <span class="text-xs text-stone-400">10</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['categorie' => 'lotions']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('categorie') === 'lotions' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Lotions & Eaux Florales</span>
                                <span class="text-xs text-stone-400">11</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['categorie' => 'serums']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('categorie') === 'serums' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Sérums Natur’Élixir</span>
                                <span class="text-xs text-stone-400">3</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['categorie' => 'cremes']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('categorie') === 'cremes' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Crèmes Visage</span>
                                <span class="text-xs text-stone-400">4</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['categorie' => 'laits-et-cremes']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('categorie') === 'laits-et-cremes' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Laits & Crèmes Corps</span>
                                <span class="text-xs text-stone-400">4</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['categorie' => 'huiles-et-beurres']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('categorie') === 'huiles-et-beurres' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Huiles & Beurre de Cacao</span>
                                <span class="text-xs text-stone-400">10</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['section' => 'box']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('section') === 'box' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Box Visage & Corps</span>
                                <span class="text-xs text-stone-400">9</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['categorie' => 'baumes-a-levres']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('categorie') === 'baumes-a-levres' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Baumes à Lèvres</span>
                                <span class="text-xs text-stone-400">1</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop.index', ['categorie' => 'accessoires']) }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-brand-50 {{ request('categorie') === 'accessoires' ? 'bg-brand-50 text-brand-700 font-bold' : 'text-stone-700' }}">
                                <span>Accessoires Beauté</span>
                                <span class="text-xs text-stone-400">3</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Filter by Skin Type -->
                <div class="bg-white p-5 rounded-3xl border border-stone-200/80 shadow-2xs">
                    <h3 class="font-serif text-base font-bold text-stone-900 mb-3">Par besoin de peau</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Peaux sèches', 'Peaux mixtes à grasses', 'Peaux sensibles', 'Teint terne & Taches', 'Tous types de peaux'] as $stype)
                            <a href="{{ route('shop.index', ['peau' => $stype]) }}"
                               class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ request('peau') === $stype ? 'bg-brand-600 text-white' : 'bg-cacao-50 text-stone-700 hover:bg-brand-50 hover:text-brand-700' }}">
                                {{ $stype }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Custom Product CTA Card -->
                <div class="bg-gradient-to-br from-brand-700 to-cacao-900 text-white p-6 rounded-3xl shadow-md space-y-3">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-brand-200">Sur-Mesure</span>
                    <h4 class="font-serif text-xl font-bold">Voulez-vous un produit personnalisé ?</h4>
                    <p class="text-xs text-brand-100 leading-relaxed">
                        Si vous avez besoin d’un soin formulé sur-mesure ou de conseils de notre pharmacienne, lancez votre diagnostic.
                    </p>
                    <a href="{{ route('custom.index') }}" class="inline-block w-full text-center py-2.5 px-4 rounded-xl bg-white text-brand-700 font-bold text-xs hover:bg-brand-50 transition">
                        Commander sur-mesure →
                    </a>
                </div>
            </aside>

            <!-- Product Grid (Right 9 cols) -->
            <div class="lg:col-span-9">
                <!-- Toolbar -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 bg-white p-4 rounded-2xl border border-stone-200/70">
                    <p class="text-xs sm:text-sm text-stone-600">
                        Affichage de <strong>{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong> sur <strong>{{ $products->total() }}</strong> résultats
                        @if(request('q'))
                            pour « <strong>{{ request('q') }}</strong> »
                        @endif
                    </p>

                    <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-2">
                        @foreach(request()->except('orderby', 'page') as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <label for="orderby" class="text-xs text-stone-500 font-medium">Trier par :</label>
                        <select id="orderby" name="orderby" onchange="this.form.submit()" class="rounded-xl border border-stone-200 px-3 py-1.5 text-xs font-semibold text-stone-800 focus:outline-none focus:border-brand-600">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Plus récents & Best-sellers</option>
                            <option value="popularity" {{ $sort === 'popularity' ? 'selected' : '' }}>Popularité</option>
                            <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Note moyenne</option>
                            <option value="price" {{ $sort === 'price' ? 'selected' : '' }}>Tarif croissant</option>
                            <option value="price-desc" {{ $sort === 'price-desc' ? 'selected' : '' }}>Tarif décroissant</option>
                        </select>
                    </form>
                </div>

                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-3xl p-12 text-center border border-stone-200">
                        <p class="font-serif text-xl font-bold text-stone-800">Aucun soin ne correspond à votre filtre</p>
                        <p class="text-sm text-stone-500 mt-1 mb-5">Essayez un autre mot-clé ou réinitialisez les filtres de la boutique.</p>
                        <a href="{{ route('shop.index') }}" class="px-6 py-2.5 rounded-full bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 transition">
                            Voir tous les 54 produits
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>

@endsection

