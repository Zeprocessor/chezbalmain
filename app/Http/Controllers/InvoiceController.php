<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InvoiceController extends Controller
{
    /**
     * Télécharger la facture PDF d'une commande.
     */
    public function download(Request $request, Order $order): Response
    {
        // Vérifier que l'utilisateur est le propriétaire de la commande ou un admin
        $user = $request->user();

        if ($user->id !== $order->user_id && !$user->isAdmin()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette facture.');
        }

        // Charger les relations nécessaires
        $order->load(['user', 'items.product', 'items.variant', 'shippingAddress']);

        // Générer le PDF
        $pdf = Pdf::loadView('pdfs.invoice', compact('order'));

        // Configurer le PDF
        $pdf->setPaper('a4', 'portrait');

        // Retourner le PDF en téléchargement
        return $pdf->download("facture-{$order->order_number}.pdf");
    }
}
