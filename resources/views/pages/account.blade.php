@extends('layouts.app')

@section('title', "Mon Compte - Natur'Derm Cosmetics")

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

        @if($user)
            <!-- Logged In Customer Dashboard -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-8 mb-10 border-b border-stone-200">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Espace Client Privilège</span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-1">Bonjour, {{ $user->name }}</h1>
                    <p class="text-sm text-stone-500">{{ $user->email }} • {{ $user->phone }} • {{ $user->city }}</p>
                </div>
                <form action="{{ route('account.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-white border border-stone-300 text-xs font-bold text-stone-700 hover:bg-stone-100 transition cursor-pointer">
                        Se déconnecter
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Orders History (8 cols) -->
                <div class="lg:col-span-8 space-y-6">
                    <h2 class="font-serif text-2xl font-bold text-stone-900">Mes Commandes ({{ $orders->count() }})</h2>

                    @forelse($orders as $order)
                        <div class="bg-white rounded-3xl p-6 border border-stone-200/80 shadow-2xs space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-stone-100">
                                <div>
                                    <span class="font-bold text-sm text-stone-900">Commande #{{ $order->order_number }}</span>
                                    <span class="text-xs text-stone-400 ml-2">{{ $order->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="px-3 py-1 rounded-full bg-leaf-50 text-leaf-700 text-xs font-bold">{{ $order->statusLabel() }}</span>
                                    <span class="font-extrabold text-sm text-brand-600">{{ number_format($order->total, 0, ',', ' ') }} CFA</span>
                                </div>
                            </div>
                            <div class="text-xs text-stone-600 space-y-1">
                                @foreach($order->items as $item)
                                    <p>• {{ $item->product_name }} × {{ $item->quantity }} ({{ number_format($item->line_total, 0, ',', ' ') }} CFA)</p>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-3xl p-8 text-center border border-stone-200/80">
                            <p class="text-sm text-stone-600">Vous n’avez pas encore passé de commande.</p>
                            <a href="{{ route('shop.index') }}" class="inline-block mt-4 px-5 py-2.5 rounded-full bg-brand-600 text-white text-xs font-bold">Découvrir la boutique</a>
                        </div>
                    @endforelse
                </div>

                <!-- Custom Formulations (4 cols) -->
                <div class="lg:col-span-4 space-y-6">
                    <h2 class="font-serif text-2xl font-bold text-stone-900">Mes Diagnostics Sur-Mesure</h2>
                    <div class="bg-white rounded-3xl p-6 border border-stone-200/80 space-y-4">
                        <p class="text-xs text-stone-600 leading-relaxed">
                            Besoin d’ajuster votre formule personnalisée avec le Dr. Prisca Evilsone ?
                        </p>
                        <a href="{{ route('custom.index') }}" class="flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-brand-600 text-white text-center text-xs font-bold hover:bg-brand-700 transition">
                            <x-fas-wand-magic-sparkles class="w-3.5 h-3.5" />
                            <span>Nouveau Diagnostic Sur-Mesure</span>
                        </a>
                    </div>
                </div>
            </div>

        @else
            <!-- Guest Login & Registration Forms -->
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-10">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Espace Client Natur’Derm</span>
                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-1">Mon Compte</h1>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Se connecter -->
                    <div class="bg-white rounded-3xl p-8 border border-stone-200/80 shadow-xs">
                        <h2 class="font-serif text-2xl font-bold text-stone-900 mb-6">Se connecter</h2>
                        <form action="{{ route('account.login') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1.5">Adresse e-mail *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="votre@email.com" autocomplete="email" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                                @error('email')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1.5">Mot de passe *</label>
                                <input type="password" name="password" required placeholder="Votre mot de passe" autocomplete="current-password" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                                @error('password')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <label class="flex items-center gap-2 text-stone-600">
                                    <input type="checkbox" name="remember" class="rounded text-brand-600">
                                    <span>Se souvenir de moi</span>
                                </label>
                            </div>
                            <button type="submit" class="w-full py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm transition cursor-pointer">
                                Se connecter
                            </button>
                        </form>
                    </div>

                    <!-- Créer un compte -->
                    <div class="bg-white rounded-3xl p-8 border border-stone-200/80 shadow-xs">
                        <h2 class="font-serif text-2xl font-bold text-stone-900 mb-6">Créer un compte client</h2>
                        <form action="{{ route('account.register') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-stone-700 mb-1.5">Nom complet *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ex: Aïssatou Diop" autocomplete="name" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                                @error('name')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1.5">E-mail *</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="votre@email.com" autocomplete="email" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1.5">Téléphone WhatsApp *</label>
                                    <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+221 77..." autocomplete="tel" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1.5">Mot de passe *</label>
                                    <input type="password" name="password" required placeholder="Min. 6 caractères" autocomplete="new-password" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1.5">Confirmer *</label>
                                    <input type="password" name="password_confirmation" required placeholder="Confirmez" autocomplete="new-password" class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-brand-600 focus:outline-none">
                                </div>
                            </div>
                            <button type="submit" class="w-full py-3.5 rounded-xl bg-cacao-900 hover:bg-cacao-800 text-white font-bold text-sm transition cursor-pointer">
                                Créer mon compte Natur’Derm
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    </div>

@endsection

