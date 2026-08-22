<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise &agrave; jour de commande</title>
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

                            {{-- Heading --}}
                            <h2 style="margin: 0 0 10px 0; font-size: 24px; color: #1a1a1a; text-align: center;">
                                Votre commande a &eacute;t&eacute; mise &agrave; jour
                            </h2>
                            <p style="margin: 0 0 30px 0; font-size: 16px; color: #666666; text-align: center; line-height: 1.5;">
                                La commande <strong style="color: #d4af37;">{{ $order->order_number }}</strong> a un nouveau statut.
                            </p>

                            {{-- Status badge --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 30px;">
                                <tr>
                                    <td align="center">
                                        @php
                                            $statusColors = [
                                                'pending'    => ['bg' => '#fff3cd', 'text' => '#856d00', 'border' => '#ffc107'],
                                                'confirmed'  => ['bg' => '#d1ecf1', 'text' => '#0c5460', 'border' => '#17a2b8'],
                                                'processing' => ['bg' => '#e2d6f3', 'text' => '#5a3d8a', 'border' => '#7c4dff'],
                                                'shipped'    => ['bg' => '#cce5ff', 'text' => '#004085', 'border' => '#007bff'],
                                                'delivered'  => ['bg' => '#d4edda', 'text' => '#155724', 'border' => '#28a745'],
                                                'cancelled'  => ['bg' => '#f8d7da', 'text' => '#721c24', 'border' => '#dc3545'],
                                            ];
                                            $colors = $statusColors[$status] ?? ['bg' => '#e2e3e5', 'text' => '#383d41', 'border' => '#6c757d'];
                                        @endphp
                                        <span style="display: inline-block; padding: 12px 30px; border-radius: 50px; font-size: 16px; font-weight: 700; letter-spacing: 0.5px; background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}; border: 2px solid {{ $colors['border'] }};">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            {{-- Status description --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f9f9f9; border-radius: 6px; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 20px; text-align: center;">
                                        <p style="margin: 0; font-size: 15px; color: #555555; line-height: 1.6;">
                                            {{ $statusDescription }}
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            {{-- Order summary --}}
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
                                                    <strong style="color: #1a1a1a; font-size: 14px;">Date de commande</strong>
                                                    <span style="color: #666666; font-size: 14px; float: right;">{{ $order->created_at->format('d/m/Y') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px 0; border-top: 1px solid #e8e8e8;">
                                                    <strong style="color: #1a1a1a; font-size: 14px;">Total</strong>
                                                    <span style="color: #1a1a1a; font-size: 14px; font-weight: 700; float: right;">{{ number_format($order->total, 0, ',', ' ') }} FCFA</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            {{-- CTA --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('orders.show', $order) }}" style="display: inline-block; background-color: #d4af37; color: #1a1a1a; text-decoration: none; padding: 14px 40px; border-radius: 6px; font-size: 15px; font-weight: 600; letter-spacing: 0.5px;">
                                            Voir ma commande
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
