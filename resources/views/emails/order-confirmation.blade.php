<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de commande</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background-color: #1a1a1a; padding: 30px 40px; text-align: center;">
                            <h1 style="margin: 0; font-size: 28px; font-weight: 700; letter-spacing: 2px;">
                                <span style="color: #d4af37;">Chez</span>
                                <span style="color: #ffffff;"> Balmain</span>
                            </h1>
                        </td>
                    </tr>

                    {{-- Gold accent line --}}
                    <tr>
                        <td style="background-color: #d4af37; height: 4px; font-size: 0; line-height: 0;">&nbsp;</td>
                    </tr>

                    {{-- Main content --}}
                    <tr>
                        <td style="padding: 40px;">

                            {{-- Thank you heading --}}
                            <h2 style="margin: 0 0 10px 0; font-size: 24px; color: #1a1a1a; text-align: center;">
                                Merci pour votre commande !
                            </h2>
                            <p style="margin: 0 0 30px 0; font-size: 16px; color: #666666; text-align: center; line-height: 1.5;">
                                Votre commande a bien &eacute;t&eacute; enregistr&eacute;e et sera trait&eacute;e dans les plus brefs d&eacute;lais.
                            </p>

                            {{-- Order info --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f9f9f9; border-radius: 6px; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding: 5px 0;">
                                                    <strong style="color: #1a1a1a; font-size: 14px;">Commande N&deg;</strong>
                                                    <span style="color: #d4af37; font-size: 14px; font-weight: 600; float: right;">{{ $order->order_number }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px 0; border-top: 1px solid #e8e8e8;">
                                                    <strong style="color: #1a1a1a; font-size: 14px;">Date</strong>
                                                    <span style="color: #666666; font-size: 14px; float: right;">{{ $order->created_at->format('d/m/Y \à H:i') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px 0; border-top: 1px solid #e8e8e8;">
                                                    <strong style="color: #1a1a1a; font-size: 14px;">Mode de paiement</strong>
                                                    <span style="color: #666666; font-size: 14px; float: right;">Paiement &agrave; la livraison</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            {{-- Items table --}}
                            <h3 style="margin: 0 0 15px 0; font-size: 18px; color: #1a1a1a;">Articles command&eacute;s</h3>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
                                {{-- Table header --}}
                                <tr>
                                    <td style="padding: 12px 10px; background-color: #1a1a1a; color: #ffffff; font-size: 13px; font-weight: 600; border-radius: 4px 0 0 0;">Article</td>
                                    <td style="padding: 12px 10px; background-color: #1a1a1a; color: #ffffff; font-size: 13px; font-weight: 600; text-align: center;">Qt&eacute;</td>
                                    <td style="padding: 12px 10px; background-color: #1a1a1a; color: #ffffff; font-size: 13px; font-weight: 600; text-align: right;">Prix unit.</td>
                                    <td style="padding: 12px 10px; background-color: #1a1a1a; color: #ffffff; font-size: 13px; font-weight: 600; text-align: right; border-radius: 0 4px 0 0;">Total</td>
                                </tr>
                                {{-- Table body --}}
                                @foreach($order->items as $item)
                                <tr>
                                    <td style="padding: 14px 10px; border-bottom: 1px solid #eeeeee; font-size: 14px; color: #333333;">
                                        {{ $item->product->name ?? 'Produit supprimé' }}
                                    </td>
                                    <td style="padding: 14px 10px; border-bottom: 1px solid #eeeeee; font-size: 14px; color: #666666; text-align: center;">
                                        {{ $item->quantity }}
                                    </td>
                                    <td style="padding: 14px 10px; border-bottom: 1px solid #eeeeee; font-size: 14px; color: #666666; text-align: right;">
                                        {{ number_format($item->price, 0, ',', ' ') }} FCFA
                                    </td>
                                    <td style="padding: 14px 10px; border-bottom: 1px solid #eeeeee; font-size: 14px; color: #1a1a1a; font-weight: 600; text-align: right;">
                                        {{ number_format($item->total, 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                                @endforeach
                            </table>

                            {{-- Totals --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 8px 10px; font-size: 14px; color: #666666;">Sous-total</td>
                                    <td style="padding: 8px 10px; font-size: 14px; color: #666666; text-align: right;">
                                        {{ number_format($order->subtotal, 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                                @if($order->discount > 0)
                                    <tr>
                                        <td style="padding: 8px 10px; font-size: 14px; color: #27ae60;">Remise{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</td>
                                        <td style="padding: 8px 10px; font-size: 14px; color: #27ae60; text-align: right;">
                                            - {{ number_format($order->discount, 0, ',', ' ') }} FCFA
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td style="padding: 8px 10px; font-size: 14px; color: #666666;">Livraison</td>
                                    <td style="padding: 8px 10px; font-size: 14px; color: #666666; text-align: right;">
                                        @if($order->shipping_cost > 0)
                                            {{ number_format($order->shipping_cost, 0, ',', ' ') }} FCFA
                                        @else
                                            <span style="color: #27ae60;">Gratuite</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($order->tax > 0)
                                <tr>
                                    <td style="padding: 8px 10px; font-size: 14px; color: #666666;">Taxes</td>
                                    <td style="padding: 8px 10px; font-size: 14px; color: #666666; text-align: right;">
                                        {{ number_format($order->tax, 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td colspan="2" style="padding: 0; height: 1px;">
                                        <div style="border-top: 2px solid #d4af37; margin: 8px 10px;"></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px; font-size: 18px; color: #1a1a1a; font-weight: 700;">Total</td>
                                    <td style="padding: 10px; font-size: 18px; color: #d4af37; font-weight: 700; text-align: right;">
                                        {{ number_format($order->total, 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                            </table>

                            {{-- Shipping address --}}
                            @if($order->shippingAddress)
                            <h3 style="margin: 0 0 15px 0; font-size: 18px; color: #1a1a1a;">Adresse de livraison</h3>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f9f9f9; border-radius: 6px; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <p style="margin: 0 0 5px 0; font-size: 14px; color: #333333; font-weight: 600;">{{ $order->shippingAddress->full_name }}</p>
                                        <p style="margin: 0 0 3px 0; font-size: 14px; color: #666666;">{{ $order->shippingAddress->address_line1 }}</p>
                                        @if($order->shippingAddress->address_line2)
                                        <p style="margin: 0 0 3px 0; font-size: 14px; color: #666666;">{{ $order->shippingAddress->address_line2 }}</p>
                                        @endif
                                        <p style="margin: 0 0 3px 0; font-size: 14px; color: #666666;">
                                            {{ trim($order->shippingAddress->postal_code . ' ' . $order->shippingAddress->city) }}
                                        </p>
                                        @if($order->shippingAddress->state)
                                        <p style="margin: 0 0 3px 0; font-size: 14px; color: #666666;">{{ $order->shippingAddress->state }}</p>
                                        @endif
                                        <p style="margin: 0 0 5px 0; font-size: 14px; color: #666666;">{{ $order->shippingAddress->country }}</p>
                                        @if($order->shippingAddress->phone)
                                        <p style="margin: 0; font-size: 14px; color: #666666;">
                                            T&eacute;l : {{ $order->shippingAddress->phone }}
                                        </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            @endif

                            {{-- CTA --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('orders.show', $order) }}" style="display: inline-block; background-color: #d4af37; color: #1a1a1a; text-decoration: none; padding: 14px 40px; border-radius: 6px; font-size: 15px; font-weight: 600; letter-spacing: 0.5px;">
                                            Suivre ma commande
                                        </a>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #1a1a1a; padding: 30px 40px; text-align: center;">
                            <p style="margin: 0 0 8px 0; font-size: 16px; font-weight: 600; letter-spacing: 1px;">
                                <span style="color: #d4af37;">Chez</span>
                                <span style="color: #ffffff;"> Balmain</span>
                            </p>
                            <p style="margin: 0 0 5px 0; font-size: 13px; color: #999999;">
                                Pour toute question, contactez-nous :
                            </p>
                            <p style="margin: 0 0 5px 0; font-size: 13px;">
                                <a href="mailto:contact@chezbalmain.com" style="color: #d4af37; text-decoration: none;">contact@chezbalmain.com</a>
                            </p>
                            <p style="margin: 0 0 15px 0; font-size: 13px; color: #999999;">
                                T&eacute;l : +225 XX XX XX XX XX
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #666666;">
                                &copy; {{ date('Y') }} Chez Balmain. Tous droits r&eacute;serv&eacute;s.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
