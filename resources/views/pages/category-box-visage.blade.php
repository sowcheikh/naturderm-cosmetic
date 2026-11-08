@extends('layouts.app')

@section('title', "Box Visage - Routine Éclat 100% Naturelle | Natur'Derm")

@section('content')

    <section class="bg-gradient-to-br from-brand-50 via-cacao-50 to-white py-14 border-b border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="inline-block px-3.5 py-1 rounded-full bg-brand-600 text-white text-xs font-bold uppercase tracking-widest mb-3">
                    Routine éclat 100 % naturelle !
                </span>
                <h1 class="font-serif text-4xl sm:text-5xl font-bold text-stone-900">BOX VISAGE NATUR’DERM</h1>
                <p class="text-base text-stone-600 mt-3 leading-relaxed">
                    Offrez à votre peau la lumière qu’elle mérite avec la Box Visage Natur’Derm, une routine naturelle complète pour nettoyer, hydrater, nourrir et illuminer votre teint au quotidien.
                </p>
                <div class="mt-6 flex flex-wrap gap-3 text-xs font-bold">
                    <span class="px-3.5 py-2 rounded-xl bg-white border border-brand-200 text-stone-800">✓ Formulée pour peaux sensibles, sèches ou mixtes à grasses</span>
                    <span class="px-3.5 py-2 rounded-xl bg-white border border-brand-200 text-stone-800">✓ Résultats visibles dès 14 jours : teint plus lumineux</span>
                    <span class="px-3.5 py-2 rounded-xl bg-white border border-brand-200 text-stone-800">🇸🇳 Fabriquée au Sénégal</span>
                </div>

                <!-- 3 Visage Box Subcategories -->
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('shop.box.hydratation') }}" class="px-5 py-2.5 rounded-full bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 transition">
                        Box Visage Hydratation
                    </a>
                    <a href="{{ route('shop.box.imperfection') }}" class="px-5 py-2.5 rounded-full bg-leaf-600 text-white text-xs font-bold hover:bg-leaf-700 transition">
                        Box Anti-Imperfections
                    </a>
                    <a href="{{ route('shop.box.eclat') }}" class="px-5 py-2.5 rounded-full bg-cacao-800 text-white text-xs font-bold hover:bg-cacao-900 transition">
                        Box Visage Éclat
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($boxes as $box)
                <x-product-card :product="$box" />
            @endforeach
        </div>
    </section>

@endsection

