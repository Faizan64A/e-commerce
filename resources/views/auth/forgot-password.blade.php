@extends('layouts.auth')

@section('title', 'Forgot Password — RUHZA')
@section('panel_badge', 'Account Recovery')
@section('panel_title', 'Locked out? We will get you back in seconds.')
@section('panel_desc', 'Enter your registered email address and we will send a secure, one-time link to reset your password.')
@section('panel_image', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1200&h=1500&fit=crop')

@section('content')
<div class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-[0_24px_70px_-30px_rgba(20,20,19,0.16)] sm:p-9">
    <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-[#B08D57]/30 bg-[#FAF9F6] text-[#B08D57]">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
        </svg>
    </div>

    <p class="mb-1.5 text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Password Recovery</p>
    <h1 class="font-display text-2xl font-bold tracking-tight text-[#141413] sm:text-3xl">Forgot password?</h1>
    <p class="mt-1.5 mb-6 text-sm text-stone-500">Enter your account email and we will send you a secure reset link.</p>

    <form id="forgot-form" method="POST" action="{{ route('password.email') }}" data-recaptcha-action="forgot_password" class="space-y-4">
        @csrf
        @include('partials.alerts')

        <div>
            <label for="forgot-email" class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Email Address</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-stone-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </span>
                <input
                    id="forgot-email"
                    type="email"
                    name="email"
                    required
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    autocomplete="email"
                    class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6]/60 py-3 pr-4 pl-10 text-sm font-medium text-[#141413] placeholder:text-stone-400 outline-none transition focus:border-[#141413] focus:bg-white focus:ring-2 focus:ring-[#B08D57]/25"
                >
            </div>
        </div>

        @include('partials.recaptcha')

        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#141413] py-3.5 text-xs font-bold tracking-[0.16em] text-[#FAF9F6] uppercase shadow-lg shadow-stone-900/10 transition hover:bg-[#2A2927] active:scale-[0.99]">
            <span>Send Reset Link</span>
            <svg class="h-3.5 w-3.5 text-[#B08D57]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </button>
    </form>

    <div class="mt-6 border-t border-stone-100 pt-5 text-center">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#141413] transition hover:text-[#B08D57]">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Sign In
        </a>
    </div>
</div>
@endsection
