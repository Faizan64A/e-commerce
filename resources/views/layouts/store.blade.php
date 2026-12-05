<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-hidden scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Revecart — Luxury Pakistani Pret & Atelier')</title>
    <meta name="description" content="@yield('meta_description', 'Shop luxury Pakistani pret, curated apparel, and timeless accessories at Revecart.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:site_name" content="Revecart">
    <meta property="og:title" content="@yield('title', 'Revecart — Luxury Pakistani Pret & Atelier')">
    <meta property="og:description" content="@yield('meta_description', 'Shop luxury Pakistani pret, curated apparel, and timeless accessories at Revecart.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Revecart — Luxury Pakistani Pret & Atelier')">
    <meta name="twitter:description" content="@yield('meta_description', 'Shop luxury Pakistani pret, curated apparel, and timeless accessories at Revecart.')">
    @hasSection('og_image')
        <meta name="twitter:image" content="@yield('og_image')">
    @endif
    @stack('head')
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $globalSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    'name' => 'Revecart',
                    'url' => url('/'),
                    'logo' => asset('favicon.svg'),
                ],
                [
                    '@type' => 'WebSite',
                    'name' => 'Revecart',
                    'url' => url('/'),
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('products.search') . '?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($globalSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-[#FAF9F6] font-sans antialiased text-[#141413] selection:bg-[#B08D57]/20 selection:text-[#141413]">
    @include('partials.header')
    <main class="min-w-0">
        @yield('content')
    </main>
    @include('partials.footer')

    @php
        $whatsappMessage = trim($__env->yieldContent('whatsapp_message', 'Assalam-o-Alaikum Revecart! I would like to inquire about your products.'));
    @endphp
    <a
        href="https://wa.me/923084290520?text={{ urlencode($whatsappMessage) }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat on WhatsApp"
        title="Chat on WhatsApp"
        class="fixed right-5 bottom-5 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition duration-200 hover:scale-105 hover:bg-[#20bd5a] focus:outline-none focus:ring-2 focus:ring-[#25D366] focus:ring-offset-2"
    >
        <svg class="h-7 w-7 fill-current" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.82 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.01-2.42c.27-.29.58-.36.77-.36h.56c.18 0 .42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.19-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.19.73-.85.92-1.14.19-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
        </svg>
    </a>
    @stack('scripts')
</body>
</html>
