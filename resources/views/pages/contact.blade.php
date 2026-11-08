@extends('layouts.app')

@section('title', "Contact - Natur'Derm Cosmetics Dakar")

@section('content')

    <section class="bg-gradient-to-r from-brand-50 via-cacao-100 to-brand-50 py-14 border-b border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600">À votre écoute à Dakar</span>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-stone-900 mt-1">Contactez Natur’Derm</h1>
            <p class="text-sm sm:text-base text-stone-600 max-w-xl mx-auto mt-2">
                Une question sur une routine, une commande ou un soin personnalisé ? Écrivez directement au Dr. Prisca Evilsone.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Contact Info Cards (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white p-7 rounded-3xl border border-stone-200/80 space-y-5">
                    <h2 class="font-serif text-2xl font-bold text-stone-900">Coordonnées Directes</h2>
                    <div class="space-y-4 text-sm">
                        <div class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                                <x-fas-phone class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="font-bold text-stone-900">Téléphone & WhatsApp</p>
                                <a href="tel:+221784445051" class="text-brand-600 font-semibold hover:underline">+221 78 444 50 51</a>
                                <p class="text-xs text-stone-500 mt-0.5">Disponible du lundi au samedi pour vos conseils et commandes</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                                <x-fas-envelope class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="font-bold text-stone-900">E-mail</p>
                                <a href="mailto:prisca@naturdermcosmetics.com" class="text-brand-600 font-semibold hover:underline">prisca@naturdermcosmetics.com</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                                <x-fas-location-dot class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="font-bold text-stone-900">Adresse & Livraison</p>
                                <p class="text-stone-600">Dakar – SÉNÉGAL</p>
                                <p class="text-xs text-stone-500 mt-0.5">Livraison rapide dans les 8 zones de Dakar, Rufisque, Diamniadio et régions.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-stone-100 flex flex-col gap-3">
                        <a href="https://wa.me/221784445051?text={{ urlencode('Bonjour Natur\'Derm ! Je souhaite avoir des conseils pour ma peau.') }}"
                           target="_blank" rel="noopener"
                           class="w-full py-3.5 px-5 rounded-2xl bg-[#25D366] hover:bg-[#1ebe5b] text-white font-bold text-xs flex items-center justify-center gap-2 transition shadow-sm">
                            <x-fab-whatsapp class="w-4 h-4" />
                            <span>Discuter immédiatement sur WhatsApp</span>
                        </a>
                        <div class="grid grid-cols-3 gap-2">
                            <a href="https://facebook.com/Naturdermcosmetics/" target="_blank" rel="noopener"
                               class="py-3 px-3 rounded-2xl bg-cacao-50 hover:bg-brand-50 text-stone-800 hover:text-brand-600 font-bold text-xs flex items-center justify-center gap-1.5 border border-stone-200 transition">
                                <x-fab-facebook-f class="w-3.5 h-3.5" />
                                <span>Facebook</span>
                            </a>
                            <a href="https://www.instagram.com/naturdermcosmetics/" target="_blank" rel="noopener"
                               class="py-3 px-3 rounded-2xl bg-cacao-50 hover:bg-brand-50 text-stone-800 hover:text-brand-600 font-bold text-xs flex items-center justify-center gap-1.5 border border-stone-200 transition">
                                <x-fab-instagram class="w-3.5 h-3.5" />
                                <span>Instagram</span>
                            </a>
                            <a href="https://www.snapchat.com/@naturderm" target="_blank" rel="noopener"
                               class="py-3 px-3 rounded-2xl bg-cacao-50 hover:bg-brand-50 text-stone-800 hover:text-brand-600 font-bold text-xs flex items-center justify-center gap-1.5 border border-stone-200 transition">
                                <x-fab-snapchat class="w-3.5 h-3.5" />
                                <span>Snapchat</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form (7 cols) -->
            <div class="lg:col-span-7 bg-white p-8 sm:p-10 rounded-3xl border border-stone-200/80 shadow-xs">
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900 mb-2">Écrivez-moi</h2>
                <p class="text-xs text-stone-500 mb-6">Remplissez le formulaire ci-dessous, nous vous répondrons très rapidement.</p>

                <form action="{{ route('pages.contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Votre nom (obligatoire) *</label>
                            <input type="text" name="name" required class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Votre adresse de messagerie (obligatoire) *</label>
                            <input type="email" name="email" required class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Téléphone / WhatsApp</label>
                            <input type="tel" name="phone" placeholder="+221 ..." class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1.5">Objet</label>
                            <input type="text" name="subject" placeholder="Conseil routine, suivi commande, produit sur-mesure..." class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5">Votre message *</label>
                        <textarea name="message" rows="5" required placeholder="Comment pouvons-nous vous aider ?" class="w-full rounded-xl border border-stone-200 p-4 text-sm focus:border-brand-600 focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="px-8 py-4 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md transition cursor-pointer">
                        Envoyer mon message →
                    </button>
                </form>
            </div>

        </div>
    </div>

@endsection

