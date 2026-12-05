<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public User $user)
    {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Welcome to Revecart');
    }

    public function content(): Content
    {
        $firstName = str($this->user->name)->trim()->before(' ')->toString();

        return new Content(
            html: 'emails.auth.welcome',
            text: 'emails.auth.welcome-text',
            with: [
                'firstName' => $firstName !== '' ? $firstName : $this->user->name,
                'storeUrl' => url('/'),
                'shopUrl' => route('products.index', absolute: true),
                'favoritesUrl' => route('favorites', absolute: true),
                'ordersUrl' => route('orders.index', absolute: true),
            ],
        );
    }
}
