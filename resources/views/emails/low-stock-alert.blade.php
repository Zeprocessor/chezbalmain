<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alerte stock faible</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background-color: #1a1a1a; padding: 30px 40px; text-align: center;">
                            <h1 style="margin: 0; font-size: 24px; font-weight: 700; letter-spacing: 2px;">
                                <span style="color: #dc3545;">&#9888;</span>
                                <span style="color: #ffffff;"> Alerte Stock &mdash; </span>
                                <span style="color: #d4af37;">Chez</span>
                                <span style="color: #ffffff;"> Balmain</span>
                            </h1>
                        </td>
                    </tr>

                    {{-- Red accent line for urgency --}}
                    <tr>
                        <td style="background-color: #dc3545; height: 4px; font-size: 0; line-height: 0;">&nbsp;</td>
                    </tr>

                    {{-- Main content --}}
                    <tr>
                        <td style="padding: 40px;">

                            {{-- Alert heading --}}
                            <h2 style="margin: 0 0 10px 0; font-size: 22px; color: #dc3545; text-align: center;">
                                Alerte : Stock faible d&eacute;tect&eacute;
                            </h2>
                            <p style="margin: 0 0 30px 0; font-size: 15px; color: #666666; text-align: center; line-height: 1.5;">
                                Les produits suivants ont un stock inf&eacute;rieur ou &eacute;gal &agrave; 5 unit&eacute;s.
                                Veuillez r&eacute;approvisionner au plus vite.
                            </p>

                            {{-- Products table --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 30px; border-collapse: collapse;">
                                {{-- Table header --}}
                                <tr>
                                    <td style="padding: 12px 10px; background-color: #1a1a1a; color: #ffffff; font-size: 13px; font-weight: 600; border-radius: 4px 0 0 0;">
                                        Produit
                                    </td>
                                    <td style="padding: 12px 10px; background-color: #1a1a1a; color: #ffffff; font-size: 13px; font-weight: 600; text-align: center;">
                                        SKU
                                    </td>
                                    <td style="padding: 12px 10px; background-color: #1a1a1a; color: #ffffff; font-size: 13px; font-weight: 600; text-align: center; border-radius: 0 4px 0 0;">
                                        Stock actuel
                                    </td>
                                </tr>
                                {{-- Table body --}}
                                @foreach($products as $product)
                                <tr>
                                    <td style="padding: 14px 10px; border-bottom: 1px solid #eeeeee; font-size: 14px; color: #333333; font-weight: 500;">
                                        {{ $product->name }}
                                    </td>
                                    <td style="padding: 14px 10px; border-bottom: 1px solid #eeeeee; font-size: 13px; color: #888888; text-align: center; font-family: 'Courier New', monospace;">
                                        {{ $product->sku ?? '&mdash;' }}
                                    </td>
                                    <td style="padding: 14px 10px; border-bottom: 1px solid #eeeeee; text-align: center;">
                                        @if($product->quantity == 0)
                                            <span style="display: inline-block; padding: 4px 14px; border-radius: 50px; font-size: 13px; font-weight: 700; background-color: #f8d7da; color: #721c24; border: 1px solid #dc3545;">
                                                {{ $product->quantity }}
                                            </span>
                                        @elseif($product->quantity <= 2)
                                            <span style="display: inline-block; padding: 4px 14px; border-radius: 50px; font-size: 13px; font-weight: 700; background-color: #fff3cd; color: #856d00; border: 1px solid #ffc107;">
                                                {{ $product->quantity }}
                                            </span>
                                        @else
                                            <span style="display: inline-block; padding: 4px 14px; border-radius: 50px; font-size: 13px; font-weight: 700; background-color: #ffeeba; color: #856d00; border: 1px solid #e0a800;">
                                                {{ $product->quantity }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </table>

                            {{-- Summary --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #fff3cd; border-radius: 6px; margin-bottom: 30px; border: 1px solid #ffc107;">
                                <tr>
                                    <td style="padding: 15px 20px; text-align: center;">
                                        <p style="margin: 0; font-size: 14px; color: #856d00; font-weight: 600;">
                                            {{ $products->count() }} produit(s) n&eacute;cessite(nt) un r&eacute;approvisionnement
                                            &bull;
                                            {{ $products->where('quantity', 0)->count() }} en rupture de stock
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            {{-- CTA --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/admin/products') }}" style="display: inline-block; background-color: #d4af37; color: #1a1a1a; text-decoration: none; padding: 14px 40px; border-radius: 6px; font-size: 15px; font-weight: 600; letter-spacing: 0.5px;">
                                            G&eacute;rer les produits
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
                            <p style="margin: 0 0 15px 0; font-size: 13px; color: #999999;">
                                Notification automatique de gestion des stocks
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
