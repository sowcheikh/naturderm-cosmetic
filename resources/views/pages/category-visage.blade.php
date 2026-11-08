@extends('layouts.app')

@section('title', "Tous nos produits pour le Visage - Natur'Derm")

@section('content')

    <!-- Hero Banner Visage -->
    <section class="bg-gradient-to-br from-brand-50 via-cacao-50 to-white py-14 border-b border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full bg-brand-100 text-brand-700 text-xs font-bold uppercase tracking-widest mb-3">
                Dermo-Cosmétique Visage 100 % Naturelle
            </span>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-stone-900">Tous nos produits pour le Visage</h1>
            <p class="text-sm sm:text-base text-stone-600 max-w-2xl mx-auto mt-3">
                Une routine complète formulée sans alcool ni parabens : nettoyants doux, eaux florales pures, sérums concentrés Natur’Élixir, crèmes Hydra’Éclat et huiles vierges.
            </p>

            <!-- Anchor Sticky Navigation Pills -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-2">
                @foreach($sections as $anchor => $sec)
                    <a href="#{{ $anchor }}" class="px-4 py-2 rounded-full bg-white hover:bg-brand-600 text-stone-700 hover:text-white border border-brand-200 text-xs font-bold shadow-2xs transition">
                        {{ $sec['title'] }} ({{ $sec['products']->count() }})
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-20">
        @foreach($sections as $anchor => $sec)
            <section id="{{ $anchor }}" class="scroll-mt-28">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between pb-6 mb-8 border-b border-stone-200 gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand-600">{{ $sec['badge'] }}</span>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mt-1">{{ $sec['title'] }}</h2>
                        <p class="text-sm text-stone-600 mt-1 max-w-2xl">{{ $sec['subtitle'] }}</p>
                    </div>
                    <span class="text-xs font-bold text-stone-500 bg-cacao-100 px-3.5 py-1.5 rounded-full shrink-0">
                        {{ $sec['products']->count() }} soin(s) disponible(s)
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($sec['products'] as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>

@endsection

