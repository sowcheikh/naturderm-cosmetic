@extends('layouts.app')

@section('title', "Nos Ingrédients Naturels - Beurre de Cacao & Huiles Végétales | Natur'Derm")

@section('content')

    <!-- Hero -->
    <section class="bg-gradient-to-br from-cacao-900 via-cacao-800 to-brand-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block px-4 py-1 rounded-full bg-white/15 text-amber-200 text-xs font-bold uppercase tracking-widest mb-3">
                Pharmacopée Africaine & Actifs Purs
            </span>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold">Nos Ingrédients Naturels</h1>
            <p class="text-base sm:text-lg text-cacao-100 max-w-2xl mx-auto mt-3">
                Natur’Derm utilise exclusivement du beurre de cacao 100 % pur, des huiles végétales vierges, des eaux florales, des actifs botaniques et des fragrances naturelles.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-20">

        <!-- Section 1: Le Beurre de Cacao -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-white rounded-[2rem] p-8 sm:p-12 border border-stone-200/80 shadow-xs">
            <div class="lg:col-span-5">
                <img src="https://naturdermcosmetics.com/wp-content/uploads/2023/12/Beurre-de-cacao.jpg" alt="Beurre de Cacao Pur Natur'Derm" class="rounded-3xl w-full h-80 object-cover shadow-md">
            </div>
            <div class="lg:col-span-7 space-y-4">
                <span class="px-3.5 py-1 rounded-full bg-cacao-100 text-cacao-800 text-xs font-bold uppercase tracking-wider">Notre Produit Phare</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">Le Beurre de Cacao 100 % Pur</h2>
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Parfois confondu avec le Beurre de Karité et pourtant très différent, le cacao est plébiscité pour les soins de la peau noire. Du beurre de cacao 100 % pur qui nourrit votre peau <strong>sans laisser de film gras</strong>.
                </p>
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Il est <strong>nourrissant, cicatrisant, apaisant</strong>, riche en vitamines et minéraux (vitamines A, B, C, E, fer, calcium) et en antioxydants. Cela fait de ce beurre un excellent soin anti-âge : il protège la peau, lui redonne son élasticité, prévient les vergetures et la rend douce et éclatante.
                </p>
            </div>
        </section>

        <!-- Section 2: Les Huiles Végétales Vierges -->
        <section>
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Nos Huiles & Nos Actifs</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-1">Huiles Végétales Vierges : Coco, Carotte, Palmiste & Amande Douce</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-3xl border border-stone-200/80 shadow-2xs space-y-3">
                    <span class="text-2xl">🥥</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900">Huile de Coco Vierge</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        De par ses vertus adoucissantes, nourrissantes, émollientes et protectrices, elle lutte efficacement contre la déshydratation. Riche en vitamines A et E qui sont de puissants antioxydants, elle apaise et satine l’épiderme.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-stone-200/80 shadow-2xs space-y-3">
                    <span class="text-2xl">🥕</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900">Huile de Carotte Vierge</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Elle possède des propriétés adoucissantes et unifiantes grâce à son taux élevé de provitamine A (bêta-carotène). Elle retarde le vieillissement de la peau, la rend souple et lui procure un teint lumineux « bonne mine » naturel.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-stone-200/80 shadow-2xs space-y-3">
                    <span class="text-2xl">🌴</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900">Huile de Palmiste & Huile de Baobab</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Très nourrissantes et régénérantes, elles sont idéales pour les peaux sensibles, sèches ou tiraillées par l’harmattan. Elles restaurent la souplesse cutanée en profondeur.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-stone-200/80 shadow-2xs space-y-3">
                    <span class="text-2xl">🌸</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900">Huile d’Amande Douce</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Elle adoucit et protège la peau en lui redonnant de la vigueur et de l’éclat. Apaisante, elle soulage les irritations et les démangeaisons. Parfaite pour les peaux sèches, en prévention des vergetures, et adaptée à la peau délicate des enfants.
                    </p>
                </div>
            </div>
        </section>

        <!-- Products using Cocoa Butter -->
        <section>
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900">Nos soins formulés au Beurre de Cacao</h2>
                <a href="{{ route('shop.index') }}" class="text-sm font-bold text-brand-600 hover:underline">Voir toute la boutique →</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($cacaoProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>

    </div>

@endsection

