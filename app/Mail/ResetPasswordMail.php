<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $customerName,
        public string $resetUrl,
        public int $expiresInMinutes,
    ) {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reset your Revecart password');
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.auth.reset-password',
            text: 'emails.auth.reset-password-text',
            with: [
                'storeUrl' => url('/'),
            ],
        );
    }
}
