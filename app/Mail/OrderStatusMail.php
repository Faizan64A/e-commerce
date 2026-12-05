<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $eventType = 'placed',
    ) {
        $this->afterCommit();
        $this->order->loadMissing(['items.product.images']);
    }

    public function envelope(): Envelope
    {
        $subject = $this->eventType === 'placed'
            ? "Your Revecart order {$this->order->order_number} is confirmed"
            : "Update on Revecart order {$this->order->order_number}: ".ucfirst($this->order->status);

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.orders.status',
            text: 'emails.orders.status-text',
            with: [
                'orderUrl' => $this->order->user_id
                    ? route('orders.show', $this->order, absolute: true)
                    : null,
                'trackUrl' => route('orders.track', [
                    'order_number' => $this->order->order_number,
                ], absolute: true),
                'storeUrl' => url('/'),
            ],
        );
    }
}
