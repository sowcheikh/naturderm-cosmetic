@extends('layouts.app')

@section('title', "Cosmétiques Sur-Mesure & Diagnostic de Peau - Natur'Derm")

@section('content')

    <section class="bg-brand-50 border-b border-brand-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-brand-200 text-brand-600 text-xs font-bold uppercase tracking-widest mb-3 shadow-2xs">
                <x-fas-flask class="w-3.5 h-3.5 text-brand-600" />
                <span>Laboratoire Dermo-Cosmétique Natur’Derm — Dakar</span>
            </span>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-stone-900">Vos produits faits sur mesure par Natur’Derm</h1>
            <p class="text-base sm:text-lg text-stone-600 max-w-3xl mx-auto mt-3">
                Votre peau est unique, vous êtes UNIQUE. Répondez à ce diagnostic conçu par <strong class="text-stone-900">Dr. Prisca Evilsone</strong> (Docteur en pharmacie) pour commander votre préparation personnalisée ou découvrir la routine adaptée à votre épiderme.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

        @if(session('formulation_created'))
            @php
                $rawFormulation = session('formulation_created');
                $fReference = data_get($rawFormulation, 'reference', 'DIAG-ND');
                $fFullName = data_get($rawFormulation, 'full_name', '');
                $fSkinType = data_get($rawFormulation, 'skin_type', request('skin_type', ''));
                $fPhone = data_get($rawFormulation, 'phone', '');
                $fConcerns = (array) data_get($rawFormulation, 'concerns', []);
            @endphp
            <div class="mb-12 bg-leaf-50 border-2 border-leaf-500 rounded-3xl p-8 shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-leaf-600 text-white text-xs font-bold uppercase">
                            <x-fas-circle-check class="w-3.5 h-3.5" />
                            <span>Demande enregistrée — Réf : {{ $fReference }}</span>
                        </span>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900">
                            Merci {{ $fFullName }} ! Votre diagnostic a été transmis au Dr. Prisca Evilsone.
                        </h2>
                        <p class="text-sm text-stone-700">
                            Type de peau : <strong>{{ $fSkinType }}</strong> • Téléphone : <strong>{{ $fPhone }}</strong>
                        </p>
                    </div>
                    <a href="https://wa.me/221784445051?text={{ urlencode('Bonjour Dr. Prisca ! Je viens de remplir mon diagnostic Sur-Mesure (Réf ' . $fReference . '). Nom: ' . $fFullName . ', Type de peau: ' . $fSkinType . ', Objectifs: ' . implode(', ', $fConcerns)) }}"
                       target="_blank" rel="noopener"
                       class="px-6 py-4 rounded-2xl bg-[#25D366] hover:bg-[#1ebe5b] text-white font-bold text-sm shadow-md transition shrink-0 flex items-center justify-center gap-2">
                        <x-fab-whatsapp class="w-4 h-4" />
                        <span>Envoyer mon diagnostic sur WhatsApp</span>
                    </a>
                </div>
            </div>
        @endif

        @if($recommendedBox || $recommendedProducts->count() > 0)
            <div class="mb-14 bg-white rounded-3xl p-8 border border-brand-200 shadow-md">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Recommandation Dermo-Cosmétique Immédiate</span>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mt-1 mb-6">
                    Votre Routine Natur’Derm recommandée pour : {{ request('skin_type') }}
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @if($recommendedBox)
                        <x-product-card :product="$recommendedBox" />
                    @endif
                    @foreach($recommendedProducts->take(3) as $rp)
                        <x-product-card :product="$rp" />
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Form (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-3xl p-8 sm:p-10 border border-stone-200/80 shadow-xs">
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mb-2">Formulaire de Diagnostic & Formulation Personnalisée</h2>
                <p class="text-sm text-stone-500 mb-8">
                    Savons naturels, crèmes visage, chantilly au beurre de cacao, crèmes de douche gommantes… Précisez vos besoins ci-dessous.
                </p>

                <form action="{{ route('custom.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Votre nom complet *</label>
                            <input type="text" name="full_name" value="{{ old('full_name', auth()->user()?->name) }}" required placeholder="Ex: Fatou Ndiaye" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Téléphone / WhatsApp *</label>
                            <input type="tel" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required placeholder="+221 77 ..." class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Adresse e-mail</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" placeholder="votre@email.com" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                    </div>

                    <!-- Step 1: Skin Type -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-700 mb-2.5">1. Quel est votre type de peau ? *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach([
                                'Peau Sèche à Très Sèche' => 'Tiraillements, manque de souplesse, aspect crocodile',
                                'Peau Mixte à Grasse' => 'Brillance zone T, pores dilatés, excès de sébum',
                                'Peau Sensible & Réactive' => 'Rougeurs, démangeaisons, intolérance aux parfums',
                                'Peau Normale en quête d’Éclat' => 'Besoin d’unification, d’entretien et de bonne mine',
                            ] as $sLabel => $sDesc)
                                <label class="cursor-pointer">
                                    <input type="radio" name="skin_type" value="{{ $sLabel }}" required class="peer sr-only" {{ (request('skin_type') === $sLabel || (!request('skin_type') && $loop->first)) ? 'checked' : '' }}>
                                    <div class="p-4 rounded-2xl border-2 border-stone-200 peer-checked:border-brand-600 peer-checked:bg-brand-50/70 transition">
                                        <p class="font-bold text-sm text-stone-900">{{ $sLabel }}</p>
                                        <p class="text-xs text-stone-500 mt-0.5">{{ $sDesc }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 2: Skin Concerns -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-700 mb-2.5">2. Quelles sont vos problématiques principales ? (Plusieurs choix possibles)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs font-semibold text-stone-700">
                            @foreach([
                                'Transition / Arrêt de la dépigmentation',
                                'Taches brunes & Hyperpigmentation',
                                'Boutons d’acné & Imperfections',
                                'Teint terne ou irrégulier',
                                'Sécheresse intense & Desquamation',
                                'Prévention / Soin des vergetures (Grossesse)',
                            ] as $concern)
                                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-cacao-50 border border-stone-200/70 cursor-pointer hover:bg-brand-50/40">
                                    <input type="checkbox" name="concerns[]" value="{{ $concern }}" class="rounded text-brand-600 focus:ring-brand-600">
                                    <span>{{ $concern }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 3: Desired Custom Products -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-700 mb-2.5">3. Quels produits sur-mesure souhaitez-vous faire préparer ?</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs font-semibold text-stone-700">
                            @foreach([
                                'Savon naturel sur-mesure',
                                'Crème visage personnalisée',
                                'Chantilly au beurre de cacao',
                                'Lait corporel sur-mesure',
                                'Crème de douche gommante',
                                'Sérum dermo-traitant',
                            ] as $prodType)
                                <label class="flex items-center gap-2 p-3 rounded-xl bg-cacao-50 border border-stone-200/70 cursor-pointer hover:bg-brand-50/40">
                                    <input type="checkbox" name="desired_products[]" value="{{ $prodType }}" class="rounded text-brand-600">
                                    <span>{{ $prodType }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 4: Preferred Ingredients -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-brand-700 mb-2.5">4. Vos huiles et actifs préférés :</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Beurre de Cacao Pur', 'Huile de Carotte', 'Huile de Busserole', 'Huile de Baobab', 'Huile de Papaye', 'Huile d’Amande Douce', 'Neem & Tea Tree', 'Avoine & Miel', 'Formule 100 % Sans Parfum'] as $ing)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="preferred_ingredients[]" value="{{ $ing }}" class="peer sr-only">
                                    <span class="inline-block px-3.5 py-2 rounded-full border border-stone-200 bg-white peer-checked:bg-brand-600 peer-checked:text-white peer-checked:border-brand-600 text-xs font-semibold text-stone-700 transition">
                                        {{ $ing }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Précisions supplémentaires pour Dr. Prisca Evilsone :</label>
                        <textarea name="message" rows="3" placeholder="Décrivez votre routine actuelle, vos allergies éventuelles ou vos objectifs..." class="w-full rounded-xl border border-stone-200 p-4 text-sm focus:border-brand-600 focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="w-full py-4 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/20 transition cursor-pointer flex items-center justify-center gap-2">
                        <x-fas-wand-magic-sparkles class="w-4 h-4" />
                        <span>Obtenir ma recommandation & Envoyer ma demande sur-mesure</span>
                    </button>
                </form>
            </div>

            <!-- Right Column Info (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-7 rounded-3xl border border-stone-200/80 space-y-4">
                    <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-bold">L’expertise Pharmacienne</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900">Pourquoi opter pour un soin personnalisé ?</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Chaque peau réagit différemment au climat, au stress ou aux anciens produits utilisés. En ajustant la concentration en <strong>beurre de cacao</strong>, en huiles végétales vierges et en actifs botaniques, Dr. Prisca Evilsone crée la formule exacte dont votre peau a besoin.
                    </p>
                    <div class="pt-3 border-t border-stone-100 space-y-2.5 text-xs text-stone-700">
                        <p class="flex items-center gap-2">
                            <x-fab-whatsapp class="w-4 h-4 text-[#25D366] shrink-0" />
                            <span><strong>WhatsApp direct :</strong> <a href="https://wa.me/221784445051" target="_blank" rel="noopener" class="hover:text-brand-600">+221 78 444 50 51</a></span>
                        </p>
                        <p class="flex items-center gap-2">
                            <x-fas-envelope class="w-3.5 h-3.5 text-brand-600 shrink-0" />
                            <span><strong>E-mail :</strong> <a href="mailto:prisca@naturdermcosmetics.com" class="hover:text-brand-600">prisca@naturdermcosmetics.com</a></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

