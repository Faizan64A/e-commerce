<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryMail;
use App\Mail\ContactReceivedMail;
use App\Models\ContactMessage;
use App\Support\Recaptcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            ...Recaptcha::rules('contact'),
        ], Recaptcha::messages());

        unset($data['g-recaptcha-response']);

        $inquiry = ContactMessage::query()->create($data);

        Mail::to(config('mail.from.address'))->queue(new ContactInquiryMail($inquiry));
        Mail::to($inquiry->email)->queue(new ContactReceivedMail($inquiry));

        return back()->with('status', 'Message sent. We will reply soon.');
    }
}
