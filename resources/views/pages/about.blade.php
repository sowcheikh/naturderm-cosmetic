@extends('layouts.app')

@section('title', "Qui suis-je ? - Dr. Prisca Evilsone | Natur'Derm Cosmetics")

@section('content')

    <section class="bg-gradient-to-br from-brand-50 via-cacao-50 to-white py-16 border-b border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5">
                    <div class="rounded-[2rem] overflow-hidden shadow-xl border-4 border-white bg-white p-2">
                        <img src="{{ asset('uploads/naturderm-soins-maison-scaled.jpg') }}" alt="Dr. Prisca Evilsone - Natur'Derm" class="w-full h-auto rounded-2xl object-contain">
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-5">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-brand-100 text-brand-700 text-xs font-bold uppercase tracking-widest">
                        À Propos de Natur’Derm • Qui suis-je ?
                    </span>
                    <h1 class="font-serif text-3xl sm:text-5xl font-bold text-stone-900 leading-tight">
                        Natur’Derm : des soins cosmétiques naturels et personnalisés
                    </h1>
                    <div class="space-y-4 text-stone-700 text-base leading-relaxed">
                        <p>
                            Je m’appelle <strong>Prisca Evilsone</strong>, je suis <strong>Docteur en pharmacie, biologiste médicale</strong> et passionnée de cosmétiques naturels.
                        </p>
                        <p>
                            Il est important d’embellir sa peau par des soins et produits tout en profitant des bienfaits de la nature. Une belle peau débute par de bonnes habitudes et une routine bien adaptée.
                        </p>
                        <p>
                            Chaque peau est unique, différente et donc mérite ce qu’il y a de mieux pour sa santé. <strong>Natur’Derm apporte à votre peau ce qu’il lui faut grâce à des produits cosmétiques naturels.</strong>
                        </p>
                        <p>
                            Nous utilisons essentiellement <strong>le beurre de CACAO</strong> qui reste notre produit phare, des huiles végétales bio et essentielles, et des actifs naturels pour vous proposer des formules hydratantes, nourrissantes, unifiantes et même apaisantes pour les peaux les plus fragiles.
                        </p>
                        <p class="font-serif italic text-xl text-brand-700 font-semibold pt-2">
                            « Natur’Derm reste à l’écoute de sa clientèle pour des formulations plus personnalisées car vous êtes unique. Avec Natur’Derm, restez Belle au Naturel. »
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-4 pt-4">
                        <a href="{{ route('pages.contact') }}" class="px-6 py-3.5 rounded-full bg-brand-600 text-white font-bold text-sm hover:bg-brand-700 transition">
                            Contactez-moi
                        </a>
                        <a href="{{ route('custom.index') }}" class="px-6 py-3.5 rounded-full bg-white border border-brand-200 text-brand-700 font-bold text-sm hover:bg-brand-50 transition">
                            Commander un soin sur-mesure
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="font-serif text-3xl font-bold text-stone-900 text-center mb-10">Ce que nos clientes disent de Natur’Derm</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($testimonials as $review)
                <div class="bg-white p-6 rounded-3xl border border-stone-200/80 shadow-xs flex flex-col justify-between">
                    <p class="text-sm text-stone-700 italic leading-relaxed">« {{ $review->comment }} »</p>
                    <div class="mt-4 pt-3 border-t border-stone-100">
                        <p class="font-bold text-sm text-stone-900">{{ $review->author_name }}</p>
                        <p class="text-xs text-brand-600">{{ $review->author_role }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

@endsection

