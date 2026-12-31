<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de commande #{{ $order->order_number }} — Natur'Derm</title>
</head>
<body style="margin:0; padding:0; background-color:#fcfaf9; font-family:'Helvetica Neue', Helvetica, Arial, sans-serif; color:#292524;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#fcfaf9; padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="620" cellpadding="0" cellspacing="0" style="max-width:620px; width:100%; background-color:#ffffff; border-radius:20px; overflow:hidden; border:1px solid #f3cfe0;">
                    <!-- En-tête -->
                    <tr>
                        <td style="background-color:#bf3060; padding:28px 32px; text-align:center;">
                            <h1 style="margin:0; color:#ffffff; font-size:24px; letter-spacing:0.3px;">Natur’Derm Cosmetics</h1>
                            <p style="margin:6px 0 0; color:#fae8ef; font-size:13px;">La Beauté au Naturel — Dakar, Sénégal</p>
                        </td>
                    </tr>

                    <!-- Message de bienvenue -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 8px; font-size:12px; font-weight:bold; text-transform:uppercase; letter-spacing:1px; color:#bf3060;">
                                Commande confirmée
                            </p>
                            <h2 style="margin:0 0 14px; font-size:22px; color:#1c1917;">
                                Merci {{ $order->first_name }} pour votre commande !
                            </h2>
                            <p style="margin:0 0 22px; font-size:15px; line-height:1.6; color:#57534e;">
                                Nous avons bien enregistré votre commande <strong>#{{ $order->order_number }}</strong> passée le {{ $order->created_at->format('d/m/Y à H:i') }}. Notre équipe vous contactera très prochainement au <strong>{{ $order->phone }}</strong> pour organiser la livraison.
                            </p>

                            <!-- Infos clés -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#fdf5f8; border:1px solid #fae8ef; border-radius:14px; margin-bottom:24px;">
                                <tr>
                                    <td style="padding:16px 20px; font-size:13px; color:#44403c; line-height:1.7;">
                                        <strong>N° de commande :</strong> #{{ $order->order_number }}<br>
                                        <strong>Client :</strong> {{ $order->first_name }} {{ $order->last_name }}<br>
                                        <strong>Téléphone / WhatsApp :</strong> {{ $order->phone }}<br>
                                        <strong>E-mail :</strong> {{ $order->email }}<br>
                                        <strong>Adresse :</strong> {{ $order->address_1 }}@if($order->address_2), {{ $order->address_2 }}@endif, {{ $order->city }} ({{ $order->country }})<br>
                                        <strong>Zone de livraison :</strong> {{ $order->shipping_method_label }}<br>
                                        <strong>Mode de paiement :</strong> {{ $order->paymentMethodLabel() }}
                                        @if($order->order_notes)
                                            <br><strong>Notes :</strong> {{ $order->order_notes }}
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            @if($order->ship_to_different_address && !empty($order->shipping_address_data))
                                <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f2f0; border-radius:14px; margin-bottom:24px;">
                                    <tr>
                                        <td style="padding:14px 20px; font-size:13px; color:#44403c; line-height:1.6;">
                                            <strong>Adresse d’expédition différente :</strong><br>
                                            {{ $order->shipping_address_data['first_name'] ?? '' }} {{ $order->shipping_address_data['last_name'] ?? '' }}<br>
                                            {{ $order->shipping_address_data['address_1'] ?? '' }} — {{ $order->shipping_address_data['city'] ?? '' }}<br>
                                            Tél : {{ $order->shipping_address_data['phone'] ?? '' }}
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <!-- Détail produits -->
                            <h3 style="margin:0 0 12px; font-size:16px; color:#1c1917;">Récapitulatif de vos soins</h3>
                            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; font-size:14px;">
                                <thead>
                                    <tr style="border-bottom:2px solid #f3cfe0; color:#78716c; font-size:12px; text-transform:uppercase;">
                                        <th align="left" style="padding:10px 0;">Produit</th>
                                        <th align="center" style="padding:10px 8px;">Qté</th>
                                        <th align="right" style="padding:10px 0;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr style="border-bottom:1px solid #f5f2f0;">
                                            <td style="padding:12px 0; color:#1c1917;">
                                                <strong>{{ $item->product_name }}</strong>
                                                @if($item->variation_label)
                                                    <br><span style="font-size:12px; color:#bf3060;">{{ $item->variation_label }}</span>
                                                @endif
                                            </td>
                                            <td align="center" style="padding:12px 8px; color:#57534e;">{{ $item->quantity }}</td>
                                            <td align="right" style="padding:12px 0; font-weight:bold; color:#1c1917;">{{ number_format($item->line_total, 0, ',', ' ') }} CFA</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Totaux -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:16px; font-size:14px;">
                                <tr>
                                    <td style="padding:6px 0; color:#57534e;">Sous-total</td>
                                    <td align="right" style="padding:6px 0; font-weight:bold;">{{ number_format($order->subtotal, 0, ',', ' ') }} CFA</td>
                                </tr>
                                @if($order->discount_amount > 0)
                                    <tr>
                                        <td style="padding:6px 0; color:#3d7a47;">Code promo ({{ $order->coupon_code }})</td>
                                        <td align="right" style="padding:6px 0; font-weight:bold; color:#3d7a47;">−{{ number_format($order->discount_amount, 0, ',', ' ') }} CFA</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td style="padding:6px 0; color:#57534e;">Frais d’expédition</td>
                                    <td align="right" style="padding:6px 0; font-weight:bold;">{{ number_format($order->shipping_cost, 0, ',', ' ') }} CFA</td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 0 6px; border-top:2px solid #f3cfe0; font-size:16px; font-weight:bold; color:#1c1917;">Total à régler</td>
                                    <td align="right" style="padding:14px 0 6px; border-top:2px solid #f3cfe0; font-size:18px; font-weight:bold; color:#bf3060;">{{ number_format($order->total, 0, ',', ' ') }} CFA</td>
                                </tr>
                            </table>

                            <!-- CTA WhatsApp -->
                            <div style="text-align:center; margin-top:28px;">
                                @php
                                    $waMsg = "Bonjour Natur'Derm ! Voici ma commande #" . $order->order_number . " (" . number_format($order->total, 0, ',', ' ') . " CFA).";
                                @endphp
                                <a href="https://wa.me/221784445051?text={{ urlencode($waMsg) }}" style="display:inline-block; background-color:#25D366; color:#ffffff; text-decoration:none; font-weight:bold; font-size:14px; padding:13px 26px; border-radius:999px;">
                                    Contacter Natur’Derm sur WhatsApp (+221 78 444 50 51)
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Pied de page -->
                    <tr>
                        <td style="background-color:#3d3d3d; padding:20px 32px; text-align:center; color:#d6d3d1; font-size:12px; line-height:1.6;">
                            <strong style="color:#ffffff;">Natur’Derm Cosmetics</strong> — Dakar, Sénégal<br>
                            Tél & WhatsApp : +221 78 444 50 51 • contact@naturdermcosmetics.com
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
