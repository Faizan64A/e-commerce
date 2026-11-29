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
        $this->order->loadMissing('items');
    }

    public function envelope(): Envelope
    {
        $subject = $this->eventType === 'placed'
            ? "Order Confirmed: {$this->order->order_number}"
            : "Order {$this->order->order_number} Status Updated: " . ucfirst($this->order->status);

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.status',
        );
    }
}
