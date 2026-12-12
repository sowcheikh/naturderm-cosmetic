@extends('layouts.app')

@section('title', "Accueil - Natur'Derm | La Beauté au Naturel — Cosmétiques Naturels & Personnalisés à Dakar")

@section('content')

    <!-- HERO SECTION -->
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-50 via-cacao-50 to-white pt-10 pb-20 lg:py-24 border-b border-brand-100/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Column -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-brand-200 shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-brand-600 animate-pulse"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-700">Dermo-Cosmétique Naturelle • Dakar, Sénégal</span>
                    </div>

                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold text-brand-600 leading-[1.12] tracking-tight">
                        Natur’Derm
                        <span class="block font-baseline text-2xl sm:text-3xl lg:text-4xl font-light text-brand-400 mt-1.5">
                            La Beauté au Naturel
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-stone-600 leading-relaxed max-w-2xl">
                        Créée à Dakar par <strong>Dr. Prisca Evilsone</strong>, Docteur en pharmacie et biologiste médicale. Nos soins visage et corps sont formulés à base de <strong>beurre de cacao 100 % pur</strong> et d’huiles végétales vierges, garantis <strong>0 % actif nocif et 0 % dépigmentant</strong>.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('shop.index') }}" class="px-7 py-4 rounded-full bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm sm:text-base shadow-lg shadow-brand-600/25 transition flex items-center gap-2.5">
                            <span>Visitez notre boutique</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('custom.index') }}" class="px-7 py-4 rounded-full bg-white hover:bg-brand-50 text-brand-700 border-2 border-brand-200 font-bold text-sm sm:text-base transition flex items-center gap-2">
                            <span>Produit Sur-Mesure</span>
                        </a>
                    </div>

                    <!-- Mini Trust Metrics -->
                    <div class="pt-6 grid grid-cols-3 gap-4 border-t border-brand-100 max-w-lg">
                        <div>
                            <p class="font-serif text-2xl font-bold text-brand-600">54+</p>
                            <p class="text-xs text-stone-500 font-medium">Soins & Box Naturels</p>
                        </div>
                        <div>
                            <p class="font-serif text-2xl font-bold text-leaf-600">0 %</p>
                            <p class="text-xs text-stone-500 font-medium">Actif Éclaircissant</p>
                        </div>
                        <div>
                            <p class="font-serif text-2xl font-bold text-cacao-800">+5 ans</p>
                            <p class="text-xs text-stone-500 font-medium">D’expertise Pharmacienne</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Visual Composition -->
                <div class="lg:col-span-5 relative">
                    <div class="rounded-[2rem] overflow-hidden shadow-xl border border-brand-100 bg-white">
                        <div class="p-3 sm:p-4 bg-white flex items-center justify-center">
                            <img src="https://naturdermcosmetics.com/wp-content/uploads/2026/08/file_00000000f75c820c9e744795ad87838d-scaled.png"
                                 alt="Gamme Natur'Derm Cosmetics"
                                 class="w-full h-auto max-h-[420px] object-contain rounded-2xl">
                        </div>
                        <div class="border-t border-stone-100 bg-cacao-50 px-5 py-4 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-brand-600">Ingrédient Signature</p>
                                <p class="font-serif text-base font-bold text-stone-900">Beurre de Cacao 100 % Pur</p>
                                <p class="text-xs text-stone-500">Toucher non gras • Éclat & Anti-vergetures</p>
                            </div>
                            <a href="{{ route('pages.ingredients') }}" class="px-3.5 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 transition shrink-0">
                                Découvrir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 PILLARS OF REASSURANCE (Exact 4 pillars from Natur'Derm homepage) -->
    <section class="py-14 bg-white border-b border-stone-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-center gap-4 p-5 rounded-2xl bg-cacao-50 border border-stone-100">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2024/12/soins-scaled.jpg" alt="Soins naturels" class="w-16 h-16 rounded-2xl object-cover shrink-0 shadow-xs">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-leaf-600">Plus de 5 ans</span>
                        <h3 class="font-serif text-base font-bold text-stone-900">Soins naturels & écologiques</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Respectueux de votre peau et de la nature</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-5 rounded-2xl bg-cacao-50 border border-stone-100">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2024/12/non-eclaircissant-scaled.jpg" alt="0 éclaircissant" class="w-16 h-16 rounded-2xl object-cover shrink-0 shadow-xs">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-brand-600">Mix Tradition-Science</span>
                        <h3 class="font-serif text-base font-bold text-stone-900">0 actif nocif & 0 éclaircissant</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Formules saines pour toute la famille</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-5 rounded-2xl bg-cacao-50 border border-stone-100">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2024/12/ingredients2.jpg" alt="Ingrédients locaux" class="w-16 h-16 rounded-2xl object-cover shrink-0 shadow-xs">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-cacao-700">Économie Solidaire</span>
                        <h3 class="font-serif text-base font-bold text-stone-900">Ingrédients locaux valorisés</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Beurre de cacao, baobab, carotte, neem</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-5 rounded-2xl bg-cacao-50 border border-stone-100">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2024/12/marque-scaled.jpg" alt="Marque Sénégalaise" class="w-16 h-16 rounded-2xl object-cover shrink-0 shadow-xs">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-brand-600">Pour une beauté Africaine</span>
                        <h3 class="font-serif text-base font-bold text-stone-900">Une marque Sénégalaise</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Créée à Dakar par une pharmacienne</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 UNIVERS CATEGORIES (Visage, Corps, Nos Box) -->
    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Explorez Nos Univers</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-2">Une gamme complète pour votre peau</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Visage -->
            <a href="{{ route('shop.visage') }}" class="group rounded-3xl overflow-hidden shadow-sm hover:shadow-xl border border-stone-200/80 hover:border-brand-300 bg-white transition flex flex-col">
                <div class="aspect-[4/3] bg-white p-4 flex items-center justify-center border-b border-stone-100 overflow-hidden">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2026/08/HYDRA-ECLAT-CREME-PS-1-scaled.jpg" alt="Soins Visage" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-600 text-[11px] font-bold uppercase tracking-wider">32 Soins ciblés</span>
                        <h3 class="font-serif text-2xl font-bold text-stone-900 mt-3 group-hover:text-brand-600 transition">Visage</h3>
                        <p class="text-sm text-stone-600 mt-1">Nettoyants, Eaux Florales, Sérums Natur’Élixir, Crèmes Hydra’Éclat & Huiles vierges</p>
                    </div>
                    <span class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 mt-4 group-hover:translate-x-1 transition-transform">
                        Découvrir la gamme Visage →
                    </span>
                </div>
            </a>

            <!-- Corps -->
            <a href="{{ route('shop.corps') }}" class="group rounded-3xl overflow-hidden shadow-sm hover:shadow-xl border border-stone-200/80 hover:border-brand-300 bg-white transition flex flex-col">
                <div class="aspect-[4/3] bg-white p-4 flex items-center justify-center border-b border-stone-100 overflow-hidden">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2026/08/file_000000008b5c71fd892a1b0b42ca45ba.png" alt="Soins Corps" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-leaf-50 text-leaf-700 text-[11px] font-bold uppercase tracking-wider">Au Beurre de Cacao</span>
                        <h3 class="font-serif text-2xl font-bold text-stone-900 mt-3 group-hover:text-brand-600 transition">Corps</h3>
                        <p class="text-sm text-stone-600 mt-1">Laits Velouté & Multivitaminé, Cocoa Body Butter, Savons surgras & Huiles de massage</p>
                    </div>
                    <span class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 mt-4 group-hover:translate-x-1 transition-transform">
                        Découvrir la gamme Corps →
                    </span>
                </div>
            </a>

            <!-- Nos Box -->
            <a href="{{ route('shop.box') }}" class="group rounded-3xl overflow-hidden shadow-sm hover:shadow-xl border border-stone-200/80 hover:border-brand-300 bg-white transition flex flex-col">
                <div class="aspect-[4/3] bg-white p-4 flex items-center justify-center border-b border-stone-100 overflow-hidden">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2026/08/Box-Purete-complet-scaled.jpg" alt="Nos Box Routines" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-[11px] font-bold uppercase tracking-wider">9 Coffrets Complets</span>
                        <h3 class="font-serif text-2xl font-bold text-stone-900 mt-3 group-hover:text-brand-600 transition">Nos Box</h3>
                        <p class="text-sm text-stone-600 mt-1">Routines clés en main : Anti-Imperfections, Éclat Lumière, Hydratation & Box Corps</p>
                    </div>
                    <span class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 mt-4 group-hover:translate-x-1 transition-transform">
                        Explorer toutes nos Box →
                    </span>
                </div>
            </a>
        </div>
    </section>

    <!-- BESTSELLERS SECTION -->
    <section class="py-16 bg-white border-y border-stone-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Une gamme de produits cosmétiques naturels</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-1">Nos produits les plus vendus</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-brand-50 text-brand-700 font-bold text-sm hover:bg-brand-600 hover:text-white transition">
                    <span>Visiter toute la boutique (54 soins)</span>
                    <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($bestsellers as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- REVELATEUR D'ECLAT & TOUCHER NON GRAS (Authentic Storytelling) -->
    <section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 grid grid-cols-2 gap-4 items-center">
                <div class="rounded-3xl bg-white p-2 border border-stone-100 shadow-md overflow-hidden">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2020/07/huile-produits-naturels.jpg" alt="Huiles et beurre de cacao Natur'Derm" class="rounded-2xl object-contain w-full h-auto">
                </div>
                <div class="rounded-3xl bg-white p-2 border border-stone-100 shadow-md overflow-hidden mt-6">
                    <img src="https://naturdermcosmetics.com/wp-content/uploads/2024/08/Beurre-de-caca-2.jpeg" alt="Beurre de cacao pur" class="rounded-2xl object-contain w-full h-auto">
                </div>
            </div>

            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-leaf-100 text-leaf-700 text-xs font-bold uppercase tracking-wider">
                    Toucher non gras & Révélateur d’éclat
                </div>

                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 leading-tight">
                    Redonnez à votre peau tout son éclat naturel grâce au Beurre de Cacao
                </h2>

                <div class="space-y-4 text-stone-600 text-sm sm:text-base leading-relaxed">
                    <p>
                        En prenant soin de votre peau avec des formules d’origine naturelle et <strong>non dépigmentantes</strong>, vous lui permettez de retrouver sa santé et sa luminosité originelle sans film gras.
                    </p>
                    <p>
                        Riche en vitamines A, B, C, E et en antioxydants, notre <strong>beurre de cacao pur</strong> assouplit l’épiderme, répare les zones sèches et <strong>prévient efficacement les vergetures</strong>, notamment lors d’une grossesse.
                    </p>
                    <blockquote class="p-4 rounded-2xl bg-brand-50/70 border-l-4 border-brand-600 text-stone-800 italic text-sm">
                        « Nos produits sont sains et sans danger pour la peau. Ils conviennent à toute la famille. Natur’Derm est créée à Dakar par une pharmacienne. »
                    </blockquote>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('shop.index') }}" class="px-6 py-3.5 rounded-full bg-brand-600 text-white font-bold text-sm hover:bg-brand-700 transition shadow-sm">
                        Commandez le produit de votre choix
                    </a>
                    <a href="{{ route('pages.ingredients') }}" class="px-6 py-3.5 rounded-full bg-white border border-stone-300 text-stone-700 font-bold text-sm hover:bg-stone-50 transition">
                        Découvrir nos ingrédients
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CUSTOM FORMULATION ("Vos produits faits sur mesure par Natur'Derm") -->
    <section class="py-16 bg-brand-50 border-y border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white border border-brand-200 text-brand-600 text-xs font-bold uppercase tracking-widest shadow-2xs">
                        <x-fas-flask class="w-3.5 h-3.5 text-brand-600" />
                        <span>Exclusivité Laboratoire Natur’Derm</span>
                    </span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 leading-tight">
                        Vos produits faits sur mesure par Natur’Derm
                    </h2>
                    <p class="text-stone-600 text-base leading-relaxed">
                        Savons naturels, crèmes pour le visage, chantilly au beurre de cacao, crèmes de douche gommantes… <strong class="text-stone-900">Votre peau est unique, vous êtes UNIQUE.</strong>
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm text-stone-700">
                        <div class="flex items-center gap-2.5 bg-white border border-brand-100 rounded-xl p-3.5 shadow-2xs">
                            <x-fas-check class="w-4 h-4 text-brand-600 shrink-0" />
                            <span>Vous avez la peau sensible ou réactive ?</span>
                        </div>
                        <div class="flex items-center gap-2.5 bg-white border border-brand-100 rounded-xl p-3.5 shadow-2xs">
                            <x-fas-check class="w-4 h-4 text-brand-600 shrink-0" />
                            <span>Vous avez une peau grasse à imperfections ?</span>
                        </div>
                        <div class="flex items-center gap-2.5 bg-white border border-brand-100 rounded-xl p-3.5 shadow-2xs">
                            <x-fas-check class="w-4 h-4 text-brand-600 shrink-0" />
                            <span>Vous voulez arrêter la dépigmentation ?</span>
                        </div>
                        <div class="flex items-center gap-2.5 bg-white border border-brand-100 rounded-xl p-3.5 shadow-2xs">
                            <x-fas-check class="w-4 h-4 text-brand-600 shrink-0" />
                            <span>Vous préférez des huiles ou parfums particuliers ?</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 pt-4">
                        <a href="{{ route('custom.index') }}" class="px-7 py-4 rounded-full bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md transition">
                            Lancer mon diagnostic sur-mesure
                        </a>
                        <a href="mailto:prisca@naturdermcosmetics.com" class="px-6 py-4 rounded-full bg-white border border-brand-200 hover:border-brand-600 text-stone-800 hover:text-brand-600 font-bold text-sm transition flex items-center gap-2">
                            <x-fas-envelope class="w-4 h-4 text-brand-600" />
                            <span>prisca@naturdermcosmetics.com</span>
                        </a>
                    </div>
                </div>

                <!-- Right Card: Featured Boxes Preview -->
                <div class="lg:col-span-5 bg-white text-stone-800 rounded-3xl p-6 sm:p-8 border border-brand-100 shadow-lg">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Routines Complètes</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900 mt-1 mb-4">Nos Box Phares Prêtes à l’Emploi</h3>
                    <div class="space-y-4">
                        @foreach($featuredBoxes as $box)
                            <div class="flex items-center gap-4 p-3 rounded-2xl bg-cacao-50 hover:bg-brand-50/60 transition border border-stone-100">
                                <img src="{{ $box->image }}" alt="{{ $box->name }}" class="w-16 h-16 rounded-xl object-contain bg-white p-1 border border-stone-100 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('product.show', $box->slug) }}" class="font-serif font-bold text-sm text-stone-900 hover:text-brand-600 block truncate">
                                        {{ $box->name }}
                                    </a>
                                    <p class="text-xs font-extrabold text-brand-600 mt-0.5">{{ $box->formattedPrice() }}</p>
                                </div>
                                <a href="{{ route('product.show', $box->slug) }}" class="px-3 py-1.5 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700">
                                    Voir
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS ("Comment ça marche ?") -->
    <section class="py-16 bg-white border-b border-stone-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Simple, Rapide & Sécurisé</span>
                <h2 class="font-serif text-3xl font-bold text-stone-900 mt-1">Comment ça marche ?</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-7 rounded-3xl bg-cacao-50 border border-stone-100">
                    <div class="w-14 h-14 rounded-2xl bg-brand-600 text-white font-serif text-2xl font-bold flex items-center justify-center mx-auto mb-4 shadow-md">1</div>
                    <h3 class="font-serif text-xl font-bold text-stone-900">Visitez notre boutique</h3>
                    <p class="text-sm text-stone-600 mt-2">Explorez nos 54 soins naturels pour le visage, le corps et nos Box routines adaptées à chaque type de peau.</p>
                </div>
                <div class="text-center p-7 rounded-3xl bg-cacao-50 border border-stone-100">
                    <div class="w-14 h-14 rounded-2xl bg-brand-600 text-white font-serif text-2xl font-bold flex items-center justify-center mx-auto mb-4 shadow-md">2</div>
                    <h3 class="font-serif text-xl font-bold text-stone-900">Commandez en ligne</h3>
                    <p class="text-sm text-stone-600 mt-2">Ajoutez vos articles au panier, choisissez votre zone de livraison à Dakar (dès 2 000 CFA) et validez en 1 minute.</p>
                </div>
                <div class="text-center p-7 rounded-3xl bg-cacao-50 border border-stone-100">
                    <div class="w-14 h-14 rounded-2xl bg-leaf-600 text-white font-serif text-2xl font-bold flex items-center justify-center mx-auto mb-4 shadow-md">3</div>
                    <h3 class="font-serif text-xl font-bold text-stone-900">Recevez vos produits</h3>
                    <p class="text-sm text-stone-600 mt-2">Livraison rapide à domicile ou au bureau avec paiement en espèces à la livraison, par Wave ou Orange Money.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CLIENT TESTIMONIALS ("Toutes nos clientes nous recommandent") -->
    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Avis Clients Vérifiés</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-1">Toutes nos clientes nous recommandent</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials->take(6) as $review)
                <div class="bg-white p-6 rounded-3xl border border-stone-200/80 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                            @for($i = 0; $i < $review->rating; $i++)
                                <span>★</span>
                            @endfor
                        </div>
                        <p class="text-sm text-stone-700 italic leading-relaxed">
                            « {{ $review->comment }} »
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-sm text-stone-900">{{ $review->author_name }}</p>
                            <p class="text-xs text-brand-600">{{ $review->author_role }}</p>
                        </div>
                        <span class="text-xs font-semibold text-leaf-600 bg-leaf-50 px-2.5 py-1 rounded-full">✓ Achat vérifié</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- LATEST BLOG POSTS ("Nos Derniers Articles") -->
    <section class="py-16 bg-white border-t border-stone-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Conseils de Pharmacienne</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-1">Nos Derniers Articles</h2>
                </div>
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 hover:text-brand-700">
                    <span>Lire tous les articles du blog</span>
                    <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($latestPosts as $post)
                    <article class="bg-cacao-50 rounded-3xl overflow-hidden border border-stone-200/70 hover:shadow-lg transition flex flex-col">
                        <a href="{{ route('blog.show', $post->slug) }}" class="aspect-[16/10] bg-white p-2 border-b border-stone-100 overflow-hidden flex items-center justify-center">
                            <img src="{{ $post->image }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-full object-contain hover:scale-105 transition-transform duration-500">
                        </a>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-brand-600">{{ $post->category_name }}</span>
                                <h3 class="font-serif text-base font-bold text-stone-900 mt-1.5 line-clamp-2 hover:text-brand-600">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-xs text-stone-500 mt-2 line-clamp-3">{{ $post->excerpt }}</p>
                            </div>
                            <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 mt-4 hover:underline">
                                Lire l’article ({{ $post->reading_time }} min) →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

@endsection

