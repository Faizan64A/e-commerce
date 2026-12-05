@extends('layouts.auth')

@section('title', 'Choose a New Password — RUHZA')
@section('panel_badge', 'Security Update')
@section('panel_title', 'Set a fresh, strong password for your account.')
@section('panel_desc', 'Choose at least 8 characters. Once updated, you can sign in immediately with your new credentials.')
@section('panel_image', 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=1200&h=1500&fit=crop')

@section('content')
<div class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-[0_24px_70px_-30px_rgba(20,20,19,0.16)] sm:p-9">
    <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-[#B08D57]/30 bg-[#FAF9F6] text-[#B08D57]">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
        </svg>
    </div>

    <p class="mb-1.5 text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Account Security</p>
    <h1 class="font-display text-2xl font-bold tracking-tight text-[#141413] sm:text-3xl">Choose a new password</h1>
    <p class="mt-1.5 mb-6 text-sm text-stone-500">Use at least 8 characters. This replaces your current password.</p>

    <form method="POST" action="{{ route('password.update') }}" data-recaptcha-action="reset_password" class="space-y-4">
        @csrf
        @include('partials.alerts')
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="reset-email" class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Email Address</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-stone-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </span>
                <input
                    id="reset-email"
                    type="email"
                    name="email"
                    required
                    value="{{ old('email', $email) }}"
                    autocomplete="email"
                    class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6]/60 py-3 pr-4 pl-10 text-sm font-medium text-[#141413] placeholder:text-stone-400 outline-none transition focus:border-[#141413] focus:bg-white focus:ring-2 focus:ring-[#B08D57]/25"
                >
            </div>
        </div>

        <div>
            <label for="reset-password" class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">New Password</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-stone-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
                <input
                    id="reset-password"
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    placeholder="Minimum 8 characters"
                    autocomplete="new-password"
                    data-password-primary
                    class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6]/60 py-3 pr-11 pl-10 text-sm font-medium text-[#141413] placeholder:text-stone-400 outline-none transition focus:border-[#141413] focus:bg-white focus:ring-2 focus:ring-[#B08D57]/25"
                >
                <button type="button" data-toggle-password="reset-password" aria-label="Show new password" class="absolute inset-y-0 right-3 flex items-center text-stone-400 transition hover:text-[#141413]">
                    <svg data-eye-open class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg data-eye-closed class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
        </div>

        <div>
            <label for="reset-password-confirm" class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Confirm New Password</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-stone-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </span>
                <input
                    id="reset-password-confirm"
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    placeholder="Re-enter your new password"
                    autocomplete="new-password"
                    data-password-confirm
                    class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6]/60 py-3 pr-11 pl-10 text-sm font-medium text-[#141413] placeholder:text-stone-400 outline-none transition focus:border-[#141413] focus:bg-white focus:ring-2 focus:ring-[#B08D57]/25"
                >
                <button type="button" data-toggle-password="reset-password-confirm" aria-label="Show confirm password" class="absolute inset-y-0 right-3 flex items-center text-stone-400 transition hover:text-[#141413]">
                    <svg data-eye-open class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg data-eye-closed class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
            <p data-password-match-hint class="mt-1.5 hidden text-xs font-medium"></p>
        </div>

        @include('partials.recaptcha')

        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#141413] py-3.5 text-xs font-bold tracking-[0.16em] text-[#FAF9F6] uppercase shadow-lg shadow-stone-900/10 transition hover:bg-[#2A2927] active:scale-[0.99]">
            <span>Update Password</span>
            <svg class="h-3.5 w-3.5 text-[#B08D57]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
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
