@php
    $cartService = app(\App\Services\CartService::class);
    $cartItems = $cartService->getItems();
    $cartCount = $cartService->count();
    $cartSubtotal = $cartService->subtotal();
@endphp
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', "Natur'Derm — La Beauté au Naturel | Soins Cosmétiques Naturels & Personnalisés à Dakar")</title>
    <meta name="description" content="@yield('meta_description', "Natur'Derm Cosmetics : Soins dermo-cosmétiques 100% naturels et personnalisés créés à Dakar par le Dr. Prisca Evilsone, pharmacienne. À base de beurre de cacao pur et d'huiles végétales bio.")">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Typographie Officielle Charte Graphique Natur'Derm : Gill Sans SemiBold & Aristotelica Pro Text Extralight -->
    <link rel="preconnect" href="https://fonts.cdnfonts.com" crossorigin>
    <link href="https://fonts.cdnfonts.com/css/gill-sans-2" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/aristotelica-pro-text" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;600;700&family=Quicksand:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cacao-50 text-stone-800 font-sans antialiased selection:bg-brand-600 selection:text-white flex flex-col min-h-screen">

    <!-- Top Announcement Bar (Couleurs officielles Charte : #fb0254 & #ff4daf) -->
    <div class="bg-gradient-to-r from-brand-600 via-brand-600 to-brand-400 text-white text-xs sm:text-sm py-2.5 px-4">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 font-medium">
                <span class="inline-flex items-center gap-1 bg-white/20 px-2.5 py-0.5 rounded-full text-[11px] font-semibold tracking-wide uppercase">
                    🇸🇳 Dakar, Sénégal
                </span>
                <span>Formulés par Dr. Prisca Evilsone, Pharmacienne • <strong>0 % Actif Nocif & 0 % Éclaircissant</strong></span>
            </div>
            <div class="hidden md:flex items-center gap-5 text-xs text-white/95">
                <span>🎁 Code Promo : <strong class="text-white underline decoration-white/80">BIENVENUE10</strong> (-10%)</span>
                <a href="tel:+221784445051" class="hover:text-white transition flex items-center gap-1.5 font-semibold">
                    <x-fas-phone class="w-3.5 h-3.5 text-white" />
                    <span>+221 78 444 50 51</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Sticky Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-brand-100/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">

                <!-- Logo Natur'Derm -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Natur'Derm Logo" class="h-14 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-1 xl:gap-2 text-sm font-semibold text-stone-700">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('home') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                        Accueil
                    </a>

                    <a href="{{ route('shop.index') }}" class="px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('shop.index') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                        Boutique
                    </a>

                    <!-- Dropdown Visage -->
                    <div class="relative group">
                        <a href="{{ route('shop.visage') }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('shop.visage') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                            <span>Visage</span>
                            <svg class="w-3.5 h-3.5 opacity-70 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="absolute left-0 top-full pt-2 w-60 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="bg-white rounded-2xl shadow-xl border border-brand-100 p-2 space-y-0.5">
                                <a href="{{ route('shop.visage') }}#nettoyants" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Nettoyants & Savons</span>
                                    <span class="text-[11px] text-stone-400">9 soins</span>
                                </a>
                                <a href="{{ route('shop.visage') }}#lotions" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Lotions & Eaux Florales</span>
                                    <span class="text-[11px] text-stone-400">11 soins</span>
                                </a>
                                <a href="{{ route('shop.visage') }}#serums" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Sérums Natur’Élixir</span>
                                    <span class="text-[11px] text-stone-400">3 soins</span>
                                </a>
                                <a href="{{ route('shop.visage') }}#cremes" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Crèmes Visage Jour & Nuit</span>
                                    <span class="text-[11px] text-stone-400">4 soins</span>
                                </a>
                                <a href="{{ route('shop.visage') }}#huiles" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Huiles Végétales Vierges</span>
                                    <span class="text-[11px] text-stone-400">6 soins</span>
                                </a>
                                <a href="{{ route('shop.visage') }}#baumes-a-levres" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Baumes à Lèvres Kiss Me</span>
                                    <span class="text-[11px] text-stone-400">6 parfums</span>
                                </a>
                                <a href="{{ route('shop.visage') }}#accessoires" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Accessoires Visage</span>
                                    <span class="text-[11px] text-stone-400">2 outils</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Corps -->
                    <div class="relative group">
                        <a href="{{ route('shop.corps') }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('shop.corps') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                            <span>Corps</span>
                            <svg class="w-3.5 h-3.5 opacity-70 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="absolute left-0 top-full pt-2 w-60 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="bg-white rounded-2xl shadow-xl border border-brand-100 p-2 space-y-0.5">
                                <a href="{{ route('shop.corps') }}#nettoyants" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Nettoyants & Gant Kessa</span>
                                    <span class="text-[11px] text-stone-400">7 soins</span>
                                </a>
                                <a href="{{ route('shop.corps') }}#laits-et-cremes" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Laits & Crèmes Cacao</span>
                                    <span class="text-[11px] text-stone-400">4 soins</span>
                                </a>
                                <a href="{{ route('shop.corps') }}#huiles-et-beurres" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    <span>Huiles & Beurre de Cacao</span>
                                    <span class="text-[11px] text-stone-400">10 soins</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Box -->
                    <div class="relative group">
                        <a href="{{ route('shop.box') }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('shop.box*') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                            <span>Nos Box</span>
                            <svg class="w-3.5 h-3.5 opacity-70 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="absolute left-0 top-full pt-2 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="bg-white rounded-2xl shadow-xl border border-brand-100 p-2 space-y-0.5">
                                <a href="{{ route('shop.box') }}" class="block px-3.5 py-2 rounded-xl hover:bg-brand-50 text-brand-700 font-bold transition">
                                    Toutes les Box Routines (9)
                                </a>
                                <a href="{{ route('shop.box.visage') }}" class="block px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    Box Visage — Routine Complète
                                </a>
                                <a href="{{ route('shop.box.imperfection') }}" class="block px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    Box Anti-Imperfections (Pureté AI)
                                </a>
                                <a href="{{ route('shop.box.hydratation') }}" class="block px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    Box Visage — Hydratation
                                </a>
                                <a href="{{ route('shop.box.eclat') }}" class="block px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    Box Visage — Éclat & Lumière
                                </a>
                                <a href="{{ route('shop.box.corps') }}" class="block px-3.5 py-2 rounded-xl hover:bg-brand-50 text-stone-700 hover:text-brand-600 transition">
                                    Box Corps — Hydratation & Éclat
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('custom.index') }}" class="px-3 py-1.5 rounded-full bg-brand-50 text-brand-700 border border-brand-200 hover:bg-brand-600 hover:text-white transition flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-leaf-500"></span>
                        <span>Sur-Mesure</span>
                    </a>

                    <a href="{{ route('pages.ingredients') }}" class="px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('pages.ingredients') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                        Ingrédients
                    </a>

                    <a href="{{ route('blog.index') }}" class="px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('blog.*') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                        Blog
                    </a>

                    <a href="{{ route('pages.about') }}" class="px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('pages.about') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                        Qui suis-je ?
                    </a>

                    <a href="{{ route('pages.contact') }}" class="px-3 py-2 rounded-lg hover:text-brand-600 hover:bg-brand-50/60 transition {{ request()->routeIs('pages.contact') ? 'text-brand-600 bg-brand-50/80' : '' }}">
                        Contact
                    </a>
                </nav>

                <!-- Action Icons (Search, Account, Cart, Mobile Menu) -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Search Button -->
                    <button type="button" onclick="document.getElementById('search-modal').classList.remove('hidden')" class="p-2.5 rounded-full text-stone-600 hover:text-brand-600 hover:bg-brand-50 transition" title="Rechercher un produit ou un article">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>

                    <!-- Account Link -->
                    <a href="{{ route('account.index') }}" class="p-2.5 rounded-full text-stone-600 hover:text-brand-600 hover:bg-brand-50 transition flex items-center gap-1.5" title="Mon Compte">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        @auth
                            <span class="hidden xl:inline text-xs font-semibold text-brand-700">{{ Str::words(auth()->user()->name, 1, '') }}</span>
                        @endauth
                    </a>

                    <!-- Cart Drawer Trigger -->
                    <button type="button" onclick="document.getElementById('cart-drawer').classList.remove('hidden')" class="relative inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-brand-600 text-white hover:bg-brand-700 transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span class="text-xs font-bold">{{ $cartCount }}</span>
                        @if($cartSubtotal > 0)
                            <span class="hidden sm:inline text-xs font-medium border-l border-white/30 pl-2">{{ number_format($cartSubtotal, 0, ',', ' ') }} CFA</span>
                        @endif
                    </button>

                    <!-- Mobile Menu Toggle -->
                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="lg:hidden p-2.5 rounded-xl text-stone-700 hover:bg-brand-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-brand-100 bg-white px-4 pt-3 pb-6 space-y-2 shadow-xl">
            <form action="{{ route('shop.index') }}" method="GET" class="mb-3">
                <div class="relative">
                    <input type="text" name="q" placeholder="Rechercher un soin (cacao, savon, sérum...)" class="w-full rounded-xl border border-stone-200 pl-4 pr-10 py-2.5 text-sm focus:outline-none focus:border-brand-600">
                    <button type="submit" class="absolute right-3 top-2.5 text-stone-400 hover:text-brand-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </form>
            <div class="grid grid-cols-2 gap-2 text-sm font-semibold">
                <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Accueil</a>
                <a href="{{ route('shop.index') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Boutique (54)</a>
                <a href="{{ route('shop.visage') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Soins Visage</a>
                <a href="{{ route('shop.corps') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Soins Corps</a>
                <a href="{{ route('shop.box') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Nos Box Routines</a>
                <a href="{{ route('custom.index') }}" class="px-3 py-2.5 rounded-xl bg-brand-50 text-brand-700 font-bold">✨ Sur-Mesure</a>
                <a href="{{ route('pages.ingredients') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Ingrédients</a>
                <a href="{{ route('blog.index') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Blog Beauté</a>
                <a href="{{ route('pages.about') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Qui suis-je ?</a>
                <a href="{{ route('pages.contact') }}" class="px-3 py-2.5 rounded-xl bg-cacao-50 hover:bg-brand-50 text-stone-800">Contact</a>
            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    @if(session('cart_success'))
        <div class="bg-leaf-50 border-b border-leaf-500/30 px-4 py-3">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 text-sm font-medium text-leaf-700">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-leaf-500 text-white text-xs">✓</span>
                    <span>{{ session('cart_success') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="px-3.5 py-1.5 rounded-full bg-white border border-leaf-600/30 text-xs font-bold text-leaf-700 hover:bg-leaf-100 transition">
                        Voir le panier ({{ $cartCount }})
                    </a>
                    <a href="{{ route('checkout.index') }}" class="px-3.5 py-1.5 rounded-full bg-brand-600 text-xs font-bold text-white hover:bg-brand-700 transition">
                        Commander maintenant →
                    </a>
                </div>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-leaf-50 border-b border-leaf-500/30 px-4 py-3">
            <div class="max-w-7xl mx-auto flex items-center gap-2.5 text-sm font-medium text-leaf-700">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-leaf-500 text-white text-xs">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="bg-brand-50 border-b border-brand-200 px-4 py-3">
            <div class="max-w-7xl mx-auto flex items-center gap-2.5 text-sm font-medium text-brand-800">
                <span>ℹ️ {{ session('info') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Full-Screen Search Modal (Original Salient "Hit enter to search or ESC to close" modernized) -->
    <div id="search-modal" class="hidden fixed inset-0 z-50 bg-cacao-900/80 backdrop-blur-md flex items-start justify-center pt-24 px-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full p-6 sm:p-8 relative border border-brand-100">
            <button type="button" onclick="document.getElementById('search-modal').classList.add('hidden')" class="absolute top-5 right-5 p-2 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <p class="text-xs font-bold uppercase tracking-widest text-brand-600 mb-2">Recherche Natur’Derm</p>
            <h3 class="font-serif text-2xl font-bold text-stone-900 mb-4">Que recherchez-vous pour votre peau ?</h3>
            <form action="{{ route('shop.index') }}" method="GET" class="relative">
                <input type="text" name="q" placeholder="Ex: Beurre de cacao, Savon Papaye, Sérum, Eau florale, Box..." autofocus class="w-full rounded-2xl border-2 border-brand-200 focus:border-brand-600 focus:outline-none pl-5 pr-28 py-4 text-base text-stone-800">
                <button type="submit" class="absolute right-2 top-2 bottom-2 px-5 rounded-xl bg-brand-600 text-white font-bold text-sm hover:bg-brand-700 transition">
                    Rechercher
                </button>
            </form>
            <div class="mt-5 flex flex-wrap items-center gap-2 text-xs">
                <span class="text-stone-400 font-medium">Recherches populaires :</span>
                <a href="{{ route('shop.index', ['q' => 'Cacao']) }}" class="px-3 py-1 rounded-full bg-cacao-100 text-cacao-800 hover:bg-brand-100 hover:text-brand-700 transition">Beurre de Cacao</a>
                <a href="{{ route('shop.index', ['q' => 'Savon']) }}" class="px-3 py-1 rounded-full bg-cacao-100 text-cacao-800 hover:bg-brand-100 hover:text-brand-700 transition">Savons Naturels</a>
                <a href="{{ route('shop.index', ['q' => 'Eau Florale']) }}" class="px-3 py-1 rounded-full bg-cacao-100 text-cacao-800 hover:bg-brand-100 hover:text-brand-700 transition">Eaux Florales</a>
                <a href="{{ route('shop.index', ['q' => 'Box']) }}" class="px-3 py-1 rounded-full bg-cacao-100 text-cacao-800 hover:bg-brand-100 hover:text-brand-700 transition">Box Visage & Corps</a>
                <a href="{{ route('shop.index', ['q' => 'Sérum']) }}" class="px-3 py-1 rounded-full bg-cacao-100 text-cacao-800 hover:bg-brand-100 hover:text-brand-700 transition">Sérums Natur’Élixir</a>
            </div>
        </div>
    </div>

    <!-- Slide-Over Mini-Cart Drawer -->
    <div id="cart-drawer" class="hidden fixed inset-0 z-50 overflow-hidden">
        <div onclick="document.getElementById('cart-drawer').classList.add('hidden')" class="fixed inset-0 bg-cacao-900/60 backdrop-blur-xs transition-opacity"></div>
        <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
            <div class="w-screen max-w-md bg-white shadow-2xl flex flex-col justify-between">
                <!-- Header -->
                <div class="p-6 border-b border-stone-100 flex items-center justify-between bg-cacao-50">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-brand-600 font-bold">
                            {{ $cartCount }}
                        </span>
                        <div>
                            <h2 class="font-serif text-lg font-bold text-stone-900">Votre Panier Natur’Derm</h2>
                            <p class="text-xs text-stone-500">Paiement à la livraison, Wave ou Orange Money</p>
                        </div>
                    </div>
                    <button type="button" onclick="document.getElementById('cart-drawer').classList.add('hidden')" class="p-2 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-200/60">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Cart Items -->
                <div class="flex-1 overflow-y-auto p-6 divide-y divide-stone-100">
                    @forelse($cartItems as $item)
                        <div class="py-4 flex items-center gap-4">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 rounded-xl object-cover border border-stone-100 bg-cacao-50 shrink-0">
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('product.show', $item['slug']) }}" class="text-sm font-bold text-stone-900 hover:text-brand-600 line-clamp-1">
                                    {{ $item['name'] }}
                                </a>
                                @if(!empty($item['variation']))
                                    <p class="text-xs text-brand-600 font-medium">{{ $item['variation'] }}</p>
                                @endif
                                <p class="text-xs text-stone-500 mt-0.5">
                                    {{ $item['quantity'] }} × {{ number_format($item['unit_price'], 0, ',', ' ') }} CFA
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-stone-900">{{ number_format($item['line_total'], 0, ',', ' ') }} CFA</p>
                                <form action="{{ route('cart.remove', $item['row_id']) }}" method="POST" class="mt-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-500 hover:underline">Retirer</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-14">
                            <div class="w-16 h-16 rounded-full bg-brand-50 text-brand-500 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </div>
                            <p class="font-serif text-lg font-bold text-stone-800">Votre panier est vide</p>
                            <p class="text-sm text-stone-500 mt-1 mb-6">Découvrez nos soins au beurre de cacao pur et nos Box routines.</p>
                            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-brand-600 text-white text-sm font-bold hover:bg-brand-700 transition">
                                Explorer la boutique
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Footer -->
                @if(count($cartItems) > 0)
                    <div class="p-6 border-t border-stone-100 bg-cacao-50 space-y-4">
                        <div class="flex items-center justify-between text-base font-bold text-stone-900">
                            <span>Sous-total</span>
                            <span class="text-brand-600 text-lg">{{ number_format($cartSubtotal, 0, ',', ' ') }} CFA</span>
                        </div>
                        <p class="text-xs text-stone-500">Frais de livraison calculés à l’étape suivante selon votre zone à Dakar (à partir de 2 000 CFA).</p>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('cart.index') }}" class="py-3 px-4 rounded-xl border border-stone-300 bg-white text-center text-sm font-bold text-stone-700 hover:bg-stone-50 transition">
                                Voir le panier
                            </a>
                            <a href="{{ route('checkout.index') }}" class="py-3 px-4 rounded-xl bg-brand-600 text-center text-sm font-bold text-white hover:bg-brand-700 transition shadow-md">
                                Commander →
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer Natur'Derm (Charte Graphique : #fb0254 & #ff4daf + Gill Sans SemiBold & Aristotelica Pro Text Extralight) -->
    <footer class="bg-cacao-900 text-cacao-100 pt-16 pb-12 border-t-4 border-brand-600 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top CTA Banner inside Footer (Dégradé officiel #fb0254 -> #ff4daf de la Charte Graphique) -->
            <div class="bg-gradient-to-r from-brand-600 via-brand-500 to-brand-400 rounded-3xl p-8 sm:p-10 mb-14 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-6">
                <div>
                    <span class="inline-block font-baseline text-xs uppercase tracking-widest text-white/90 font-semibold mb-2">Cosmétique Dermo-Personnalisée</span>
                    <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-white">Offrez à votre peau la douceur qu’elle mérite</h3>
                    <p class="text-white/95 text-sm sm:text-base mt-1 max-w-2xl">
                        Peau sensible, grasse, sèche ou en transition après l’arrêt de la dépigmentation ? Faites votre diagnostic ou commandez directement en ligne.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('custom.index') }}" class="px-6 py-3.5 rounded-full bg-white text-brand-600 font-bold text-sm hover:bg-brand-50 transition shadow-md">
                        Diagnostic Sur-Mesure
                    </a>
                    <a href="{{ route('shop.index') }}" class="px-6 py-3.5 rounded-full bg-cacao-900/80 border border-white/30 text-white font-bold text-sm hover:bg-cacao-900 transition">
                        Découvrir la gamme
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-white/10">
                <!-- Col 1: Brand Info (Respect strict des sections 2.3, 2.6 et 2.7 de la Charte Graphique) -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="bg-white p-2.5 rounded-2xl shadow-sm shrink-0">
                            <img src="{{ asset('images/logo.png') }}" alt="Natur'Derm - La Beauté au Naturel" class="h-12 w-auto object-contain">
                        </div>
                        <div>
                            <span class="block font-serif text-2xl font-semibold text-brand-600 tracking-tight">Natur’Derm</span>
                            <span class="block font-baseline text-sm text-brand-400 font-light">La Beauté au Naturel</span>
                        </div>
                    </div>
                    <p class="text-sm text-cacao-200 leading-relaxed max-w-md">
                        Créée à Dakar par <strong>Dr. Prisca Evilsone</strong> (Docteur en pharmacie & biologiste médicale), Natur’Derm valorise le beurre de cacao pur et les huiles végétales de la pharmacopée africaine pour sublimer votre peau sans aucun actif éclaircissant.
                    </p>
                    <div class="space-y-2.5 text-sm text-cacao-100 pt-1">
                        <p class="flex items-center gap-2.5">
                            <x-fas-location-dot class="w-4 h-4 text-brand-400 shrink-0" />
                            <span>Dakar – SÉNÉGAL (Livraison dans les 8 zones & régions)</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <x-fas-phone class="w-4 h-4 text-brand-400 shrink-0" />
                            <a href="tel:+221784445051" class="hover:text-brand-300 transition">+221 78 444 50 51 (Appel & WhatsApp)</a>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <x-fas-envelope class="w-4 h-4 text-brand-400 shrink-0" />
                            <a href="mailto:prisca@naturdermcosmetics.com" class="hover:text-brand-300 transition">prisca@naturdermcosmetics.com</a>
                        </p>
                    </div>
                </div>

                <!-- Col 2: Gamme Visage -->
                <div>
                    <h4 class="font-serif text-base font-bold text-white mb-4">Soins du Visage</h4>
                    <ul class="space-y-2.5 text-sm text-cacao-200">
                        <li><a href="{{ route('shop.visage') }}#nettoyants" class="hover:text-brand-300 transition">Nettoyants & Savons</a></li>
                        <li><a href="{{ route('shop.visage') }}#lotions" class="hover:text-brand-300 transition">Lotions & Eaux Florales</a></li>
                        <li><a href="{{ route('shop.visage') }}#serums" class="hover:text-brand-300 transition">Sérums Natur’Élixir</a></li>
                        <li><a href="{{ route('shop.visage') }}#cremes" class="hover:text-brand-300 transition">Crèmes Hydra’Éclat</a></li>
                        <li><a href="{{ route('shop.visage') }}#huiles" class="hover:text-brand-300 transition">Huiles Végétales Vierges</a></li>
                        <li><a href="{{ route('shop.visage') }}#baumes-a-levres" class="hover:text-brand-300 transition">Baumes à Lèvres Kiss Me</a></li>
                        <li><a href="{{ route('shop.visage') }}#accessoires" class="hover:text-brand-300 transition">Accessoires Visage</a></li>
                    </ul>
                </div>

                <!-- Col 3: Gamme Corps & Box -->
                <div>
                    <h4 class="font-serif text-base font-bold text-white mb-4">Corps & Box Routines</h4>
                    <ul class="space-y-2.5 text-sm text-cacao-200">
                        <li><a href="{{ route('shop.corps') }}#nettoyants" class="hover:text-brand-300 transition">Nettoyants & Gant Kessa</a></li>
                        <li><a href="{{ route('shop.corps') }}#laits-et-cremes" class="hover:text-brand-300 transition">Laits & Chantilly Cacao</a></li>
                        <li><a href="{{ route('shop.corps') }}#huiles-et-beurres" class="hover:text-brand-300 transition">Beurre de Cacao Brut</a></li>
                        <li><a href="{{ route('shop.box.visage') }}" class="hover:text-brand-300 transition">Box Visage (Éclat / Hydra)</a></li>
                        <li><a href="{{ route('shop.box.imperfection') }}" class="hover:text-brand-300 transition">Box Anti-Imperfections</a></li>
                        <li><a href="{{ route('shop.box.corps') }}" class="hover:text-brand-300 transition">Box Corps Complète</a></li>
                    </ul>
                </div>

                <!-- Col 4: Liens Utiles & Réseaux -->
                <div>
                    <h4 class="font-serif text-base font-bold text-white mb-4">La Maison Natur’Derm</h4>
                    <ul class="space-y-2.5 text-sm text-cacao-200">
                        <li><a href="{{ route('pages.about') }}" class="hover:text-brand-300 transition">Qui suis-je ? (Dr. Prisca)</a></li>
                        <li><a href="{{ route('pages.ingredients') }}" class="hover:text-brand-300 transition">Nos Ingrédients Naturels</a></li>
                        <li><a href="{{ route('custom.index') }}" class="hover:text-brand-300 transition">Formulation Sur-Mesure</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-brand-300 transition">Le Blog Skincare (80+ conseils)</a></li>
                        <li><a href="{{ route('pages.contact') }}" class="hover:text-brand-300 transition">Nous Contacter</a></li>
                        <li><a href="{{ route('account.index') }}" class="hover:text-brand-300 transition">Mon Compte & Commandes</a></li>
                    </ul>

                    <div class="mt-6 flex items-center gap-3">
                        <a href="https://facebook.com/Naturdermcosmetics/" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-white/10 hover:bg-brand-600 flex items-center justify-center text-white transition" title="Facebook Natur'Derm">
                            <x-fab-facebook-f class="w-4 h-4" />
                        </a>
                        <a href="https://www.instagram.com/naturdermcosmetics/" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-white/10 hover:bg-brand-600 flex items-center justify-center text-white transition" title="Instagram Natur'Derm">
                            <x-fab-instagram class="w-4 h-4" />
                        </a>
                        <a href="https://www.snapchat.com/@naturderm" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-white/10 hover:bg-brand-600 flex items-center justify-center text-white transition" title="Snapchat Natur'Derm">
                            <x-fab-snapchat class="w-4 h-4" />
                        </a>
                        <a href="https://wa.me/221784445051" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-white/10 hover:bg-[#25D366] flex items-center justify-center text-white transition" title="WhatsApp Natur'Derm">
                            <x-fab-whatsapp class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-cacao-200/80">
                <p>© {{ date('Y') }} Natur’Derm Cosmetics Dakar. Tous droits réservés.</p>
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="px-3 py-1.5 rounded-lg bg-white/10 text-white font-medium">Paiement à la livraison</span>
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/10 text-white font-medium">
                        <img src="{{ asset('images/paiements/wave.webp') }}" alt="Wave Sénégal" class="w-5 h-5 rounded-sm object-contain">
                        <span>Wave Sénégal</span>
                    </span>
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/10 text-white font-medium">
                        <img src="{{ asset('images/paiements/orange-money.png') }}" alt="Orange Money" class="w-5 h-5 rounded-sm object-contain">
                        <span>Orange Money</span>
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Click-to-Chat Button (Exact match with Natur'Derm's +221 78 444 50 51 widget) -->
    <a href="https://wa.me/221784445051?text={{ urlencode('Salut! Je voudrais avoir des informations sur vos soins Natur\'Derm...') }}"
       target="_blank" rel="noopener"
       class="fixed bottom-5 right-5 z-40 flex items-center gap-2.5 bg-[#25D366] hover:bg-[#1ebe5b] text-white px-4 py-3 rounded-full shadow-xl hover:scale-105 transition-all duration-200 group">
        <x-fab-whatsapp class="w-5 h-5" />
        <span class="text-xs sm:text-sm font-bold pr-1">Conseil WhatsApp</span>
    </a>

</body>
</html>

