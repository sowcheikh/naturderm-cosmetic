@extends('layouts.app')

@section('title', $config['title'] . " - Natur'Derm")

@section('content')

    <section class="bg-gradient-to-br from-brand-50 via-cacao-50 to-white py-14 border-b border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-xs text-stone-500 mb-3">
                <a href="{{ route('home') }}" class="hover:text-brand-600">Accueil</a> /
                <a href="{{ route('shop.box') }}" class="hover:text-brand-600">Nos Box</a> /
                <span class="text-stone-800 font-semibold">{{ $config['title'] }}</span>
            </nav>

            <div class="max-w-3xl space-y-4">
                <span class="inline-block px-3.5 py-1 rounded-full bg-brand-100 text-brand-700 text-xs font-bold uppercase tracking-wider">
                    {{ $config['Tagline'] }}
                </span>
                <h1 class="font-serif text-4xl sm:text-5xl font-bold text-stone-900">{{ $config['title'] }}</h1>
                <p class="text-base text-stone-600 leading-relaxed">{{ $config['subtitle'] }}</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3">
                    @foreach($config['highlights'] as $hl)
                        <div class="p-3.5 rounded-2xl bg-white border border-brand-100 text-xs font-semibold text-stone-800 flex items-start gap-2 shadow-2xs">
                            <span class="text-leaf-600 font-bold">✓</span>
                            <span>{{ $hl }}</span>
                        </div>
                    @endforeach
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

        @if($otherBoxes->count() > 0)
            <div class="mt-20 pt-12 border-t border-stone-200">
                <h2 class="font-serif text-2xl font-bold text-stone-900 mb-6">Découvrir nos autres Box Natur’Derm</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($otherBoxes as $ob)
                        <x-product-card :product="$ob" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>

@endsection

