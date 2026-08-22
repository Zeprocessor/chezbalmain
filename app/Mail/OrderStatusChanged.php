<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The order instance.
     */
    public Order $order;

    /**
     * The new status string.
     */
    public string $status;

    /**
     * French status labels.
     */
    public static array $statusLabels = [
        'pending'    => 'En attente',
        'confirmed'  => "Confirm\u{00E9}e",
        'processing' => 'En traitement',
        'shipped'    => "Exp\u{00E9}di\u{00E9}e",
        'delivered'  => "Livr\u{00E9}e",
        'cancelled'  => "Annul\u{00E9}e",
    ];

    /**
     * French status descriptions.
     */
    public static array $statusDescriptions = [
        'pending'    => "Votre commande a \u{00E9}t\u{00E9} re\u{00E7}ue et est en attente de confirmation.",
        'confirmed'  => "Votre commande a \u{00E9}t\u{00E9} confirm\u{00E9}e et sera bient\u{00F4}t trait\u{00E9}e.",
        'processing' => "Votre commande est en cours de pr\u{00E9}paration dans nos ateliers.",
        'shipped'    => "Votre commande a \u{00E9}t\u{00E9} exp\u{00E9}di\u{00E9}e et est en route vers vous.",
        'delivered'  => "Votre commande a \u{00E9}t\u{00E9} livr\u{00E9}e avec succ\u{00E8}s. Merci pour votre confiance !",
        'cancelled'  => "Votre commande a \u{00E9}t\u{00E9} annul\u{00E9}e. Contactez-nous si vous avez des questions.",
    ];

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, string $status)
    {
        $this->order = $order->loadMissing(['items.product', 'shippingAddress', 'user']);
        $this->status = $status;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Mise \u{00E0} jour de votre commande #{$this->order->order_number}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status-changed',
            with: [
                'order'             => $this->order,
                'status'            => $this->status,
                'statusLabel'       => self::$statusLabels[$this->status] ?? $this->status,
                'statusDescription' => self::$statusDescriptions[$this->status] ?? '',
                'statusLabels'      => self::$statusLabels,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
