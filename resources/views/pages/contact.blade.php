@extends('layouts.store')

@section('title', 'Contact Us — RUHZA')

@section('content')
<div class="min-h-screen bg-[#FAF9F6]">
    <section class="border-b border-stone-200/80 bg-[#141413] py-16 text-[#FAF9F6] sm:py-20">
        <div class="site-container text-center">
            <p class="mb-3 text-[11px] font-bold tracking-[0.24em] text-[#B08D57] uppercase">Client Concierge</p>
            <h1 class="font-display text-4xl font-semibold tracking-tight sm:text-5xl">Contact Us</h1>
            <p class="mx-auto mt-4 max-w-xl text-sm text-stone-300 sm:text-base">
                Have a question about an order, sizing, or our curated collection? Our team is here to help.
            </p>
        </div>
    </section>

    <div class="site-container py-14">
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-4">
                <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                    <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">Atelier</p>
                    <p class="mt-1.5 font-display text-lg font-semibold text-[#141413]">Gulberg III, Lahore</p>
                    <p class="mt-1 text-sm text-stone-500">Pakistan</p>
                </div>
                <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                    <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">Phone &amp; WhatsApp</p>
                    <p class="mt-1.5 font-display text-lg font-semibold text-[#141413]">+92 300 1234567</p>
                    <p class="mt-1 text-sm text-stone-500">Mon – Sat, 10am – 8pm</p>
                </div>
                <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                    <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">Email</p>
                    <p class="mt-1.5 font-display text-lg font-semibold text-[#141413]">concierge@ruhza.com</p>
                    <p class="mt-1 text-sm text-stone-500">Replies within 24 hours</p>
                </div>
            </div>

            <form id="contact-form" method="POST" action="{{ route('contact.store') }}" data-recaptcha-action="contact" class="space-y-5 rounded-3xl border border-stone-200/80 bg-white p-6 sm:p-8 lg:col-span-8">
                @csrf
                @include('partials.alerts')
                <h2 class="font-display text-2xl font-semibold text-[#141413]">Send a Message</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold tracking-wide text-[#141413] uppercase">Your Name</label>
                        <input name="name" required value="{{ old('name') }}" placeholder="Enter your name" class="w-full px-4 py-3">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold tracking-wide text-[#141413] uppercase">Email Address</label>
                        <input type="email" name="email" required value="{{ old('email') }}" placeholder="you@example.com" class="w-full px-4 py-3">
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold tracking-wide text-[#141413] uppercase">Message</label>
                    <textarea name="message" rows="5" required placeholder="How can we help you?" class="w-full px-4 py-3">{{ old('message') }}</textarea>
                </div>
                @include('partials.recaptcha')
                <button type="submit" class="w-full rounded-full bg-[#141413] py-3.5 text-xs font-bold tracking-[0.16em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
