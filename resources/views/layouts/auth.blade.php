<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Revecart — Curated Store')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-[#FAF9F6] font-sans antialiased text-[#141413] selection:bg-[#B08D57]/25 selection:text-[#141413]">
    <div class="flex min-h-dvh flex-col lg:flex-row">
        {{-- Left Editorial Showcase Panel (Desktop) --}}
        <aside class="relative hidden overflow-hidden bg-[#141413] text-[#FAF9F6] lg:flex lg:w-[46%] lg:flex-col lg:justify-between lg:p-10 xl:w-[48%] xl:p-14">
            <img
                src="@yield('panel_image', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1200&h=1500&fit=crop')"
                alt="Revecart Editorial"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-45"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#141413]/85 via-[#141413]/55 to-[#141413]/95"></div>
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(176,141,87,0.28),transparent_55%)]"></div>

            <div class="relative z-10 flex items-center justify-between">
                @include('partials.logo', ['onDark' => true, 'size' => 'md'])
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-[11px] font-semibold tracking-wider text-stone-200 uppercase backdrop-blur-md transition hover:border-[#B08D57]/60 hover:text-white">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Store
                </a>
            </div>

            <div class="relative z-10">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-7 backdrop-blur-md xl:p-8">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#B08D57]/40 bg-[#B08D57]/15 px-3 py-1">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#B08D57]"></span>
                        <span class="text-[10px] font-bold tracking-[0.22em] text-[#E5C99B] uppercase">@yield('panel_badge', 'Revecart Members')</span>
                    </div>
                    <h2 class="font-display text-2xl leading-snug font-semibold text-white xl:text-3xl">
                        @yield('panel_title', 'Curated Style Across Every Category.')
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-stone-300">
                        @yield('panel_desc', 'Access saved wishlists, faster express checkout, and real-time order updates across women, men, kids, and fine jewelry.')
                    </p>

                    <div class="mt-6 grid grid-cols-3 gap-4 border-t border-white/10 pt-5 text-xs">
                        <div>
                            <p class="font-semibold text-[#E5C99B]">Express</p>
                            <p class="mt-0.5 text-stone-400">1-Click Checkout</p>
                        </div>
                        <div>
                            <p class="font-semibold text-[#E5C99B]">Wishlist</p>
                            <p class="mt-0.5 text-stone-400">Sync Across Devices</p>
                        </div>
                        <div>
                            <p class="font-semibold text-[#E5C99B]">Secure</p>
                            <p class="mt-0.5 text-stone-400">Encrypted Account</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Right Auth Workspace --}}
        <main class="relative flex flex-1 flex-col justify-between px-4 py-6 sm:px-8 sm:py-8 lg:px-12 xl:px-16">
            <div class="pointer-events-none absolute top-0 right-0 h-72 w-72 rounded-full bg-[radial-gradient(circle,rgba(176,141,87,0.14),transparent_70%)]"></div>

            {{-- Mobile Top Bar --}}
            <div class="relative z-10 flex items-center justify-between lg:justify-end">
                <div class="lg:hidden">
                    @include('partials.logo', ['size' => 'md'])
                </div>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-stone-200 bg-white px-3.5 py-1.5 text-[11px] font-semibold tracking-wider text-stone-700 uppercase shadow-2xs transition hover:border-[#B08D57] hover:text-[#141413] lg:hidden">
                    Store
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
                <p class="hidden text-xs font-medium text-stone-400 lg:block">
                    Protected by standard encryption
                </p>
            </div>

            {{-- Main Auth Card Slot --}}
            <div class="relative z-10 mx-auto my-8 w-full max-w-[450px]">
                @yield('content')
            </div>

            {{-- Subtle Footer --}}
            <footer class="relative z-10 flex flex-wrap items-center justify-between gap-2 border-t border-stone-200/70 pt-4 text-xs text-stone-400">
                <span>&copy; {{ date('Y') }} Revecart. All rights reserved.</span>
                <div class="flex items-center gap-4">
                    <a href="{{ route('privacy') }}" class="transition hover:text-[#141413]">Privacy</a>
                    <a href="{{ route('terms') }}" class="transition hover:text-[#141413]">Terms</a>
                    <a href="{{ route('contact') }}" class="transition hover:text-[#141413]">Help</a>
                </div>
            </footer>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Password visibility toggles
            document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-toggle-password');
                    const input = document.getElementById(targetId);
                    if (!input) return;

                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    btn.querySelector('[data-eye-open]')?.classList.toggle('hidden', isHidden);
                    btn.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !isHidden);
                    btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                });
            });

            // Live password & confirm password match indicator
            const passwordInput = document.querySelector('[data-password-primary]');
            const confirmInput = document.querySelector('[data-password-confirm]');
            const matchHint = document.querySelector('[data-password-match-hint]');

            if (passwordInput && confirmInput && matchHint) {
                const updateMatch = () => {
                    const p1 = passwordInput.value;
                    const p2 = confirmInput.value;

                    if (!p2.length) {
                        matchHint.textContent = '';
                        matchHint.className = 'mt-1.5 hidden text-xs font-medium';
                        return;
                    }

                    matchHint.classList.remove('hidden');
                    if (p1 === p2) {
                        matchHint.textContent = 'Passwords match';
                        matchHint.className = 'mt-1.5 text-xs font-semibold text-emerald-600';
                    } else {
                        matchHint.textContent = 'Passwords do not match yet';
                        matchHint.className = 'mt-1.5 text-xs font-semibold text-rose-600';
                    }
                };

                passwordInput.addEventListener('input', updateMatch);
                confirmInput.addEventListener('input', updateMatch);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
