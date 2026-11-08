@extends('layouts.app')

@section('title', "Nos Box Beauté Naturelles - Visage, Corps & Imperfections | Natur'Derm")

@section('content')

    <!-- Hero Hub Box -->
    <section class="bg-gradient-to-br from-cacao-900 via-brand-800 to-cacao-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block px-4 py-1 rounded-full bg-white/15 text-brand-200 text-xs font-bold uppercase tracking-widest mb-3">
                🇸🇳 Coffrets Routines 100 % Bio & Artisanaux
            </span>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold">NOS BOX BEAUTÉ NATURELLES</h1>
            <p class="text-base sm:text-lg text-cacao-100 max-w-3xl mx-auto mt-3">
                Bienvenue dans l’univers des Box Natur’Derm, pensées pour révéler l’éclat naturel de votre peau avec des routines complètes Visage, Corps & Anti-Imperfections fabriquées au Sénégal.
            </p>
        </div>
    </section>

    <!-- 3 Universe Cards (Visage, Anti-Imperfections, Corps) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-7 shadow-xl border border-brand-100 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">— Visage —</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900 mt-1">Box Visage – L’éclat au naturel</h3>
                    <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                        Routine complète pour le visage regroupant nos essentiels pour une peau lumineuse, hydratée et unifiée. Disponible en version Éclat ou Hydratation (Basic & Plus).
                    </p>
                </div>
                <div class="mt-6 flex flex-wrap gap-2">
                    <a href="{{ route('shop.box.visage') }}" class="px-4 py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 transition">
                        👉 Découvrir Box Visage
                    </a>
                    <a href="{{ route('shop.box.eclat') }}" class="px-3.5 py-2.5 rounded-xl bg-brand-50 text-brand-700 text-xs font-bold hover:bg-brand-100 transition">
                        Gamme Éclat
                    </a>
                    <a href="{{ route('shop.box.hydratation') }}" class="px-3.5 py-2.5 rounded-xl bg-brand-50 text-brand-700 text-xs font-bold hover:bg-brand-100 transition">
                        Gamme Hydratation
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-xl border border-brand-100 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-leaf-600">— Anti-Imperfections —</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900 mt-1">Box Imperfections – Bye-bye boutons & taches</h3>
                    <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                        La box parfaite pour dire adieu aux boutons d’acné, à l’excès de sébum et aux taches brunes grâce à des actifs purifiants et cicatrisants (Neem, Tea Tree, Niacinamide).
                    </p>
                </div>
                <div class="mt-6">
                    <a href="{{ route('shop.box.imperfection') }}" class="inline-block px-5 py-2.5 rounded-xl bg-leaf-600 text-white text-xs font-bold hover:bg-leaf-700 transition">
                        👉 Découvrir Box Imperfections
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-xl border border-brand-100 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-cacao-700">— Corps —</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900 mt-1">Box Corps – Hydratation & Éclat</h3>
                    <p class="text-sm text-stone-600 mt-2 leading-relaxed">
                        Prenez soin de votre peau de la tête aux pieds. Spécialement conçue pour hydrater, raffermir et nourrir en profondeur les peaux sèches ou ternes au beurre de cacao.
                    </p>
                </div>
                <div class="mt-6">
                    <a href="{{ route('shop.box.corps') }}" class="inline-block px-5 py-2.5 rounded-xl bg-cacao-800 text-white text-xs font-bold hover:bg-cacao-900 transition">
                        👉 Découvrir Box Corps
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- All 9 Boxes Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Catalogue Complet des Coffrets</span>
                <h2 class="font-serif text-3xl font-bold text-stone-900 mt-1">Toutes nos Box Natur’Derm ({{ $boxes->count() }})</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($boxes as $box)
                <x-product-card :product="$box" />
            @endforeach
        </div>

        <!-- Why Choose a Natur'Derm Box -->
        <div class="mt-16 bg-white rounded-3xl p-8 sm:p-10 border border-brand-100 shadow-xs">
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mb-6">Pourquoi choisir une Box Natur’Derm ?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-stone-700">
                <div class="p-5 rounded-2xl bg-cacao-50">
                    <p class="font-bold text-stone-900 text-base mb-1">🌿 Pharmacopée Africaine 100 % Naturelle</p>
                    <p>Ingrédients purs sélectionnés par une pharmacienne : beurre de cacao brut, baobab, neem, busserole, carotte et papaye.</p>
                </div>
                <div class="p-5 rounded-2xl bg-cacao-50">
                    <p class="font-bold text-stone-900 text-base mb-1">✨ Synergie Complète Jour & Nuit</p>
                    <p>Chaque box réunit toutes les étapes (nettoyage, lotion, sérum, crème, gommage/masque) pour des résultats visibles dès 14 jours.</p>
                </div>
                <div class="p-5 rounded-2xl bg-cacao-50">
                    <p class="font-bold text-stone-900 text-base mb-1">🇸🇳 Fabrication Locale au Sénégal</p>
                    <p>Formules artisanales fraîchement préparées à Dakar, livrées chez vous avec paiement à la livraison, Wave ou Orange Money.</p>
                </div>
            </div>
        </div>
    </section>

@endsection

