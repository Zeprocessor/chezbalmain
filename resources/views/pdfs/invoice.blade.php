<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Facture {{ $order->order_number }}</title>
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333333;
            line-height: 1.5;
        }

        /* Page container */
        .invoice-container {
            padding: 30px 40px;
        }

        /* Header */
        .header {
            border-bottom: 3px solid #d4af37;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header-table {
            width: 100%;
        }

        .brand-name {
            font-size: 26px;
            font-weight: bold;
            color: #1a1a1a;
            letter-spacing: 2px;
        }

        .brand-accent {
            color: #d4af37;
        }

        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #d4af37;
            text-align: right;
            letter-spacing: 4px;
        }

        /* Invoice meta info */
        .invoice-meta {
            margin-bottom: 25px;
            background-color: #faf8f0;
            padding: 12px 18px;
            border-left: 4px solid #d4af37;
        }

        .invoice-meta table {
            width: 100%;
        }

        .invoice-meta td {
            padding: 3px 0;
            font-size: 11px;
        }

        .meta-label {
            font-weight: bold;
            color: #555555;
            width: 130px;
        }

        .meta-value {
            color: #1a1a1a;
        }

        /* Parties (seller / buyer) */
        .parties-table {
            width: 100%;
            margin-bottom: 25px;
        }

        .party-cell {
            width: 48%;
            vertical-align: top;
            padding: 15px;
            border: 1px solid #e0e0e0;
            background-color: #fafafa;
        }

        .party-cell-right {
            width: 48%;
            vertical-align: top;
            padding: 15px;
            border: 1px solid #e0e0e0;
            background-color: #fafafa;
        }

        .party-title {
            font-size: 11px;
            font-weight: bold;
            color: #d4af37;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            border-bottom: 1px solid #e8e0c8;
            padding-bottom: 5px;
        }

        .party-name {
            font-size: 13px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 4px;
        }

        .party-detail {
            font-size: 11px;
            color: #555555;
            line-height: 1.6;
        }

        /* Items table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table thead th {
            background-color: #1a1a1a;
            color: #ffffff;
            padding: 10px 12px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
        }

        .items-table thead th:last-child,
        .items-table thead th:nth-child(3),
        .items-table thead th:nth-child(4) {
            text-align: right;
        }

        .items-table thead th:nth-child(2) {
            text-align: center;
        }

        .items-table tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #e8e8e8;
            font-size: 11px;
            vertical-align: top;
        }

        .items-table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        .product-name {
            font-weight: bold;
            color: #1a1a1a;
        }

        .product-variant {
            font-size: 10px;
            color: #888888;
            margin-top: 2px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* Summary section */
        .summary-wrapper {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary-spacer {
            width: 55%;
        }

        .summary-cell {
            width: 45%;
            vertical-align: top;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {
            padding: 6px 12px;
            font-size: 11px;
        }

        .summary-label {
            text-align: left;
            color: #555555;
        }

        .summary-value {
            text-align: right;
            color: #1a1a1a;
        }

        .summary-divider td {
            border-top: 2px solid #1a1a1a;
            padding-top: 10px;
        }

        .summary-total-label {
            text-align: left;
            font-size: 14px;
            font-weight: bold;
            color: #1a1a1a;
        }

        .summary-total-value {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            color: #d4af37;
        }

        /* Payment method */
        .payment-section {
            margin-bottom: 25px;
            padding: 12px 18px;
            background-color: #faf8f0;
            border-left: 4px solid #d4af37;
        }

        .payment-title {
            font-size: 11px;
            font-weight: bold;
            color: #d4af37;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .payment-value {
            font-size: 12px;
            color: #1a1a1a;
        }

        /* Footer */
        .footer {
            border-top: 2px solid #d4af37;
            padding-top: 15px;
            text-align: center;
        }

        .footer-thanks {
            font-size: 14px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .footer-contact {
            font-size: 10px;
            color: #888888;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="invoice-container">

    {{-- ========== HEADER ========== --}}
    <div class="header">
        <table class="header-table" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 50%; vertical-align: middle;">
                    <div class="brand-name">
                        <span class="brand-accent">Chez</span> Balmain
                    </div>
                </td>
                <td style="width: 50%; vertical-align: middle;">
                    <div class="invoice-title">FACTURE</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ========== INVOICE META ========== --}}
    <div class="invoice-meta">
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td class="meta-label">Facture N° :</td>
                <td class="meta-value">{{ $order->order_number }}</td>
                <td class="meta-label" style="text-align: right; width: 130px;">Date :</td>
                <td class="meta-value" style="text-align: right;">{{ $order->created_at->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="meta-label">Commande N° :</td>
                <td class="meta-value">{{ $order->order_number }}</td>
                <td class="meta-label" style="text-align: right;">Statut :</td>
                <td class="meta-value" style="text-align: right;">
                    @switch($order->payment_status)
                        @case('paid') Payée @break
                        @case('pending') En attente @break
                        @case('failed') Échouée @break
                        @default {{ ucfirst($order->payment_status) }}
                    @endswitch
                </td>
            </tr>
        </table>
    </div>

    {{-- ========== SELLER & BUYER ========== --}}
    <table class="parties-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="party-cell">
                <div class="party-title">Vendeur</div>
                <div class="party-name">Chez Balmain</div>
                <div class="party-detail">
                    Abidjan, Côte d'Ivoire<br>
                    contact@chezbalmain.com
                </div>
            </td>
            <td style="width: 4%;"></td>
            <td class="party-cell-right">
                <div class="party-title">Client</div>
                @if($order->shippingAddress)
                    <div class="party-name">{{ $order->shippingAddress->full_name }}</div>
                    <div class="party-detail">
                        {{ $order->shippingAddress->address_line1 }}<br>
                        @if($order->shippingAddress->address_line2)
                            {{ $order->shippingAddress->address_line2 }}<br>
                        @endif
                        {{ $order->shippingAddress->city }}<br>
                        {{ $order->shippingAddress->country ?? "Côte d'Ivoire" }}<br>
                        @if($order->shippingAddress->phone)
                            Tél : {{ $order->shippingAddress->phone }}
                        @endif
                    </div>
                @else
                    <div class="party-name">{{ $order->user->name }}</div>
                    <div class="party-detail">{{ $order->user->email }}</div>
                @endif
            </td>
        </tr>
    </table>

    {{-- ========== ITEMS TABLE ========== --}}
    <table class="items-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 50%;">Produit</th>
                <th style="width: 12%; text-align: center;">Quantité</th>
                <th style="width: 19%; text-align: right;">Prix unitaire</th>
                <th style="width: 19%; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>
                        <div class="product-name">{{ $item->product->name ?? 'Produit supprimé' }}</div>
                        @if($item->variant)
                            <div class="product-variant">
                                @if($item->variant->size)Taille : {{ $item->variant->size }}@endif
                                @if($item->variant->size && $item->variant->color) | @endif
                                @if($item->variant->color)Couleur : {{ $item->variant->color }}@endif
                            </div>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->price, 0, ',', ' ') }} FCFA</td>
                    <td class="text-right">{{ number_format($item->total, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ========== SUMMARY ========== --}}
    <table class="summary-wrapper" cellpadding="0" cellspacing="0">
        <tr>
            <td class="summary-spacer"></td>
            <td class="summary-cell">
                <table class="summary-table" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="summary-label">Sous-total</td>
                        <td class="summary-value">{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    @if($order->discount > 0)
                        <tr>
                            <td class="summary-label">Remise{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</td>
                            <td class="summary-value">- {{ number_format($order->discount, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="summary-label">Livraison</td>
                        <td class="summary-value">
                            @if($order->shipping_cost > 0)
                                {{ number_format($order->shipping_cost, 0, ',', ' ') }} FCFA
                            @else
                                Gratuite
                            @endif
                        </td>
                    </tr>
                    @if($order->tax > 0)
                        <tr>
                            <td class="summary-label">TVA</td>
                            <td class="summary-value">{{ number_format($order->tax, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endif
                    <tr class="summary-divider">
                        <td class="summary-total-label">Total</td>
                        <td class="summary-total-value">{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- ========== PAYMENT METHOD ========== --}}
    <div class="payment-section">
        <div class="payment-title">Mode de paiement</div>
        <div class="payment-value">
            @switch($order->payment_method)
                @case('cod') Paiement à la livraison @break
                @case('cash_on_delivery') Paiement à la livraison @break
                @case('card') Carte bancaire @break
                @case('credit_card') Carte bancaire @break
                @case('bank_transfer') Virement bancaire @break
                @default {{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'Non spécifié')) }}
            @endswitch
        </div>
    </div>

    {{-- ========== FOOTER ========== --}}
    <div class="footer">
        <div class="footer-thanks">Merci pour votre confiance</div>
        <div class="footer-contact">
            Chez Balmain &mdash; Abidjan, Côte d'Ivoire<br>
            contact@chezbalmain.com
        </div>
    </div>

</div>

</body>
</html>
