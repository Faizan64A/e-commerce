<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use App\Mail\ContactReceivedMail;
use App\Mail\ResetPasswordMail;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class StorefrontMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_signup_queues_a_welcome_email(): void
    {
        Mail::fake();

        $this->from(route('register'))->post('/signup', [
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('products.index'));

        Mail::assertQueued(WelcomeMail::class, function (WelcomeMail $mail): bool {
            return $mail->hasTo('sara@example.com')
                && $mail->user->name === 'Sara Ali';
        });
    }

    public function test_forgot_password_queues_a_branded_reset_email(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'sara@example.com',
        ]);

        $this->from(route('password.request'))->post(route('password.email'), [
            'email' => $user->email,
        ])->assertRedirect(route('password.request'));

        Mail::assertQueued(ResetPasswordMail::class, function (ResetPasswordMail $mail) use ($user): bool {
            return $mail->hasTo($user->email)
                && $mail->customerName === $user->name
                && str_contains($mail->resetUrl, '/reset-password/');
        });
    }

    public function test_contact_form_queues_store_and_customer_emails(): void
    {
        Mail::fake();

        $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Sara Ali',
            'email' => 'sara@example.com',
            'message' => 'I have a question about sizing.',
        ])->assertRedirect(route('contact'));

        Mail::assertQueued(ContactInquiryMail::class, function (ContactInquiryMail $mail): bool {
            return $mail->hasTo(config('mail.from.address'))
                && $mail->inquiry->email === 'sara@example.com';
        });

        Mail::assertQueued(ContactReceivedMail::class, function (ContactReceivedMail $mail): bool {
            return $mail->hasTo('sara@example.com')
                && $mail->inquiry->name === 'Sara Ali';
        });
    }
}
