@extends('layouts.auth')

@section('title', $mode === 'login' ? 'Sign In — RUHZA' : 'Create Account — RUHZA')
@section('panel_badge', $mode === 'login' ? 'Member Sign In' : 'Join RUHZA')
@section('panel_title', $mode === 'login' ? 'Welcome back to effortless curation.' : 'Create your personal Revecart account.')
@section('panel_desc', $mode === 'login' ? 'Sign in to view your order history, manage saved favorites, and enjoy faster checkout.' : 'Unlock saved wishlists, seamless multi-category shopping, and early access to new drops.')

@section('content')
<div class="rounded-3xl border border-stone-200/80 bg-white p-6 shadow-[0_24px_70px_-30px_rgba(20,20,19,0.16)] sm:p-9">
    <div class="mb-6">
        <p class="mb-1.5 text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">
            {{ $mode === 'login' ? 'Account Access' : 'Get Started' }}
        </p>
        <h1 class="font-display text-3xl font-bold tracking-tight text-[#141413]">
            {{ $mode === 'login' ? 'Welcome back' : 'Create your account' }}
        </h1>
        <p class="mt-1.5 text-sm text-stone-500">
            {{ $mode === 'login' ? 'Sign in to track orders and manage your wishlist.' : 'Join RUHZA for faster checkout and saved items.' }}
        </p>
    </div>

    {{-- Mode Switcher --}}
    <div class="mb-7 grid grid-cols-2 gap-1 rounded-2xl bg-[#F3F1EC] p-1.5">
        <a href="{{ route('login') }}" class="rounded-xl py-2.5 text-center text-xs font-bold tracking-wider uppercase transition {{ $mode === 'login' ? 'bg-[#141413] text-[#FAF9F6] shadow-sm' : 'text-stone-600 hover:text-[#141413]' }}">
            Sign In
        </a>
        <a href="{{ route('register') }}" class="rounded-xl py-2.5 text-center text-xs font-bold tracking-wider uppercase transition {{ $mode === 'register' ? 'bg-[#141413] text-[#FAF9F6] shadow-sm' : 'text-stone-600 hover:text-[#141413]' }}">
            Sign Up
        </a>
    </div>

    <form id="auth-form" method="POST" action="{{ $mode === 'login' ? route('login') : route('register') }}" data-recaptcha-action="{{ $mode === 'login' ? 'login' : 'register' }}" class="space-y-4">
        @csrf
        @include('partials.alerts')

        @if ($mode === 'register')
            <div>
                <label for="auth-name" class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Full Name</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-stone-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </span>
                    <input
                        id="auth-name"
                        type="text"
                        name="name"
                        required
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        autocomplete="name"
                        class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6]/60 py-3 pr-4 pl-10 text-sm font-medium text-[#141413] placeholder:text-stone-400 outline-none transition focus:border-[#141413] focus:bg-white focus:ring-2 focus:ring-[#B08D57]/25"
                    >
                </div>
            </div>
        @endif

        <div>
            <label for="auth-email" class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Email Address</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-stone-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </span>
                <input
                    id="auth-email"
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

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="auth-password" class="block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Password</label>
                @if ($mode === 'login')
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#B08D57] transition hover:text-[#8E6F40]">Forgot password?</a>
                @endif
            </div>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-stone-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
                <input
                    id="auth-password"
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    placeholder="Minimum 8 characters"
                    autocomplete="{{ $mode === 'login' ? 'current-password' : 'new-password' }}"
                    @if ($mode === 'register') data-password-primary @endif
                    class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6]/60 py-3 pr-11 pl-10 text-sm font-medium text-[#141413] placeholder:text-stone-400 outline-none transition focus:border-[#141413] focus:bg-white focus:ring-2 focus:ring-[#B08D57]/25"
                >
                <button type="button" data-toggle-password="auth-password" aria-label="Show password" class="absolute inset-y-0 right-3 flex items-center text-stone-400 transition hover:text-[#141413]">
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

        @if ($mode === 'register')
            <div>
                <label for="auth-password-confirm" class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Confirm Password</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-stone-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </span>
                    <input
                        id="auth-password-confirm"
                        type="password"
                        name="password_confirmation"
                        required
                        minlength="8"
                        placeholder="Re-enter your password"
                        autocomplete="new-password"
                        data-password-confirm
                        class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6]/60 py-3 pr-11 pl-10 text-sm font-medium text-[#141413] placeholder:text-stone-400 outline-none transition focus:border-[#141413] focus:bg-white focus:ring-2 focus:ring-[#B08D57]/25"
                    >
                    <button type="button" data-toggle-password="auth-password-confirm" aria-label="Show confirm password" class="absolute inset-y-0 right-3 flex items-center text-stone-400 transition hover:text-[#141413]">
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
        @else
            <label class="flex cursor-pointer items-center gap-2.5 pt-0.5 select-none">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-stone-300 text-[#141413] accent-[#141413] focus:ring-[#B08D57]">
                <span class="text-xs font-medium text-stone-600">Keep me signed in on this device</span>
            </label>
        @endif

        @include('partials.recaptcha')

        <button type="submit" class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#141413] py-3.5 text-xs font-bold tracking-[0.16em] text-[#FAF9F6] uppercase shadow-lg shadow-stone-900/10 transition hover:bg-[#2A2927] active:scale-[0.99]">
            <span>{{ $mode === 'login' ? 'Sign In' : 'Create Account' }}</span>
            <svg class="h-3.5 w-3.5 text-[#B08D57]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </button>
    </form>
</div>

<p class="mt-6 text-center text-sm text-stone-500">
    @if ($mode === 'login')
        New to RUHZA? <a href="{{ route('register') }}" class="font-semibold text-[#141413] underline decoration-[#B08D57] underline-offset-4 transition hover:text-[#B08D57]">Create an account</a>
    @else
        Already have an account? <a href="{{ route('login') }}" class="font-semibold text-[#141413] underline decoration-[#B08D57] underline-offset-4 transition hover:text-[#B08D57]">Sign in</a>
    @endif
</p>
@endsection
