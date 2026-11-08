@extends('layouts.app')

@section('title', "Commande Confirmée #" . $order->order_number . " - Natur'Derm")

@section('content')

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="bg-white rounded-[2rem] p-8 sm:p-12 border border-leaf-500/40 shadow-xl space-y-8">
            <div class="text-center space-y-3">
                <div class="w-16 h-16 rounded-full bg-leaf-100 text-leaf-600 flex items-center justify-center mx-auto text-3xl font-bold">✓</div>
                <span class="px-3.5 py-1 rounded-full bg-leaf-50 text-leaf-700 text-xs font-bold uppercase tracking-wider">
                    Commande enregistrée avec succès
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">
                    Merci {{ $order->first_name }} pour votre confiance !
                </h1>
                <p class="text-sm text-stone-600 max-w-xl mx-auto">
                    Votre commande <strong>#{{ $order->order_number }}</strong> est confirmée. Notre équipe à Dakar vous contactera au <strong>{{ $order->phone }}</strong> pour coordonner la livraison.
                </p>
            </div>

            <!-- Order Summary Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-5 rounded-2xl bg-cacao-50 border border-stone-100 text-xs">
                <div>
                    <span class="text-stone-400 block">N° de commande</span>
                    <span class="font-bold text-stone-900">{{ $order->order_number }}</span>
                </div>
                <div>
                    <span class="text-stone-400 block">Date</span>
                    <span class="font-bold text-stone-900">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div>
                    <span class="text-stone-400 block">Total à régler</span>
                    <span class="font-extrabold text-brand-600 text-sm">{{ number_format($order->total, 0, ',', ' ') }} CFA</span>
                </div>
                <div>
                    <span class="text-stone-400 block">Mode de paiement</span>
                    <span class="font-bold text-stone-900">{{ $order->paymentMethodLabel() }}</span>
                </div>
            </div>

            <!-- Items -->
            <div class="space-y-3">
                <h2 class="font-serif text-xl font-bold text-stone-900">Détail des soins commandés</h2>
                <div class="divide-y divide-stone-100 border rounded-2xl border-stone-100 px-5">
                    @foreach($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between text-sm">
                            <div>
                                <span class="font-bold text-stone-900">{{ $item->product_name }}</span>
                                <span class="text-stone-500"> × {{ $item->quantity }}</span>
                                @if($item->variation_label)
                                    <span class="text-xs text-brand-600 ml-2">({{ $item->variation_label }})</span>
                                @endif
                            </div>
                            <span class="font-bold text-stone-900">{{ number_format($item->line_total, 0, ',', ' ') }} CFA</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Actions -->
            @php
                $waMsg = "Bonjour Natur'Derm ! Je viens de passer la commande #" . $order->order_number . " d'un montant total de " . number_format($order->total, 0, ',', ' ') . " CFA (" . $order->paymentMethodLabel() . "). Adresse : " . $order->address_1 . ", " . $order->city . ". Téléphone : " . $order->phone;
            @endphp
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                <a href="https://wa.me/221784445051?text={{ urlencode($waMsg) }}"
                   target="_blank" rel="noopener"
                   class="w-full sm:w-auto px-7 py-4 rounded-2xl bg-[#25D366] hover:bg-[#1ebe5b] text-white font-bold text-sm text-center shadow-md transition">
                    💬 Confirmer ma livraison sur WhatsApp
                </a>
                <a href="{{ route('shop.index') }}" class="w-full sm:w-auto px-7 py-4 rounded-2xl bg-cacao-100 hover:bg-cacao-200 text-stone-800 font-bold text-sm text-center transition">
                    Retourner à la boutique
                </a>
            </div>
        </div>
    </div>

@endsection

