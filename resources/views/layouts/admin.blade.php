<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="admin-shell">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Revecart</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell min-h-dvh antialiased">
    @php
        $adminName = auth()->user()->name;
        $adminInitials = collect(preg_split('/\s+/', trim($adminName)))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('');
        $navGroups = [
            'Overview' => [
                ['admin.dashboard', 'Dashboard'],
                ['admin.orders.index', 'Orders'],
                ['admin.shipping.index', 'Shipping'],
                ['admin.seo.index', 'SEO'],
            ],
            'Catalog' => [
                ['admin.products.index', 'Products'],
                ['admin.categories.index', 'Categories'],
                ['admin.subcategories.index', 'Subcategories'],
                ['admin.banners.index', 'Promo Banners'],
                ['admin.blog.index', 'Blog'],
                ['admin.suppliers.index', 'Suppliers'],
            ],
            'People' => [
                ['admin.customers.index', 'Customers'],
                ['admin.reviews.index', 'Reviews'],
                ['admin.messages.index', 'Messages'],
            ],
        ];
    @endphp
    <div class="admin-frame">
        <aside class="admin-side flex flex-col border-b lg:h-dvh lg:max-h-dvh lg:border-r lg:border-b-0">
            <div class="flex items-center justify-between px-5 py-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="admin-mark">R</span>
                    <span>
                        <span class="block text-sm font-semibold tracking-tight">Revecart Desk</span>
                        <span class="block text-[11px] text-[#b7ab99]">Atelier control</span>
                    </span>
                </a>
                <a href="{{ route('products.index') }}" class="text-[11px] font-semibold tracking-[0.16em] text-[#e4c48a] uppercase">Store</a>
            </div>
            <nav class="space-y-5 px-3 pb-4 lg:min-h-0 lg:flex-1 lg:overflow-y-auto">
                @foreach ($navGroups as $group => $links)
                    <div>
                        <p class="px-3 pb-2 text-[10px] font-semibold tracking-[0.2em] text-[#8d8374] uppercase">{{ $group }}</p>
                        <div class="flex gap-1 overflow-x-auto lg:block lg:space-y-1">
                            @foreach ($links as [$route, $label])
                                @php
                                    $active = request()->routeIs($route) || ($route !== 'admin.dashboard' && request()->routeIs(str_replace('.index', '.*', $route)));
                                @endphp
                                <a href="{{ route($route) }}" class="admin-nav {{ $active ? 'is-active' : '' }}">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
            <div class="mx-3 mb-4 shrink-0 rounded-2xl border border-white/8 bg-white/4 p-3">
                <div class="flex items-center gap-3">
                    <span class="admin-avatar">{{ $adminInitials }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">{{ $adminName }}</p>
                        <p class="text-[11px] tracking-wide text-[#b7ab99] uppercase">Admin</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full rounded-full border border-white/10 py-2 text-[11px] font-semibold tracking-[0.16em] text-[#d9d0c3] uppercase hover:border-rose-300/40 hover:text-rose-200">Logout</button>
                </form>
            </div>
        </aside>
        <div class="min-w-0">
            <header class="admin-top flex items-center justify-between px-5 py-4 sm:px-8">
                <div>
                    <p class="text-[11px] font-semibold tracking-[0.2em] text-[#e4c48a] uppercase">Revecart</p>
                    <h1 class="admin-title">@yield('heading')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <form method="POST" action="{{ route('admin.cache.clear') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-[#e4c48a]/35 bg-[#e4c48a]/10 px-3.5 py-1.5 text-[11px] font-semibold tracking-wider text-[#e4c48a] uppercase transition hover:border-[#e4c48a] hover:bg-[#e4c48a]/20">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Clear All Cache
                        </button>
                    </form>
                    <p class="hidden text-sm text-[#b7ab99] sm:block">{{ $adminName }}</p>
                </div>
            </header>
            <main class="px-5 py-6 sm:px-8 sm:py-8">
                @if (session('status'))
                    <div class="admin-alert admin-alert-ok">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="admin-alert admin-alert-bad">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
