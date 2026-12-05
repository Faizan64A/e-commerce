<header class="sticky top-0 z-50 border-b border-stone-200/80 bg-[#FAF9F6]/90 backdrop-blur-xl">
    @if (filled($storeAnnouncement ?? null))
        <div class="announcement-bar bg-[#141413] text-[#FAF9F6]">
            <div class="announcement-track">
                <span>{{ $storeAnnouncement }}</span>
            </div>
        </div>
    @endif

    <div class="site-container py-3">
        <div class="flex items-center gap-3 sm:gap-6">
            @include('partials.logo')

            <form action="{{ route('products.search') }}" method="get" class="relative hidden min-w-0 flex-1 max-w-md md:block lg:max-w-xl 2xl:max-w-2xl">
                <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search women, men, kids, jewelry..."
                    class="w-full rounded-full border border-stone-200 bg-white/80 py-2 pr-4 pl-10 text-sm text-[#141413] placeholder-stone-400 outline-none transition focus:border-[#B08D57] focus:bg-white focus:ring-2 focus:ring-[#B08D57]/15"
                >
            </form>

            <div class="ml-auto flex shrink-0 items-center gap-1 sm:gap-2">
                @guest
                    <a href="{{ route('register') }}" class="hidden rounded-full px-3.5 py-1.5 text-xs font-semibold tracking-wider text-stone-700 uppercase transition hover:bg-stone-200/60 hover:text-[#141413] lg:inline-flex">Sign up</a>
                    <a href="{{ route('login') }}" class="hidden rounded-full bg-[#141413] px-4 py-2 text-xs font-semibold tracking-wider text-[#FAF9F6] uppercase transition hover:bg-[#2A2927] lg:inline-flex">Login</a>
                @endguest
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden rounded-full px-3.5 py-1.5 text-xs font-semibold tracking-wider text-[#B08D57] uppercase transition hover:bg-stone-200/60 lg:inline-flex">Admin</a>
                    @endif
                    <div class="group relative hidden lg:block">
                        <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-200/90 bg-white px-3.5 py-1.5 text-xs font-semibold tracking-wider text-[#141413] transition hover:border-[#B08D57]">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#141413] text-[10px] font-bold text-[#FAF9F6] uppercase">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                            <span class="max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="h-3.5 w-3.5 text-stone-400 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                        </a>
                        <div class="invisible absolute top-full right-0 z-30 w-56 pt-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                            <div class="rounded-2xl border border-stone-200/80 bg-white p-1.5 shadow-xl">
                                <a href="{{ route('profile') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-[#F3F1EC] hover:text-[#141413]">Profile &amp; Addresses</a>
                                <a href="{{ route('orders.index') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-[#F3F1EC] hover:text-[#141413]">My Orders</a>
                                <a href="{{ route('favorites') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-[#F3F1EC] hover:text-[#141413]">Saved Wishlist</a>
                                <div class="my-1 border-t border-stone-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-rose-700 transition hover:bg-rose-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth

                <a href="{{ route('favorites') }}" class="relative rounded-full p-2.5 text-stone-700 transition hover:bg-stone-200/60 hover:text-[#141413]" aria-label="Favorites">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    <span data-fav-count class="absolute top-1 right-1 h-4 min-w-4 items-center justify-center rounded-full bg-[#B08D57] px-1 text-[10px] font-bold text-white {{ ($storeFavCount ?? 0) > 0 ? 'flex' : 'hidden' }}">{{ $storeFavCount ?? 0 }}</span>
                </a>
                <a href="{{ route('cart') }}" class="relative rounded-full p-2.5 text-stone-700 transition hover:bg-stone-200/60 hover:text-[#141413]" aria-label="Cart">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    <span data-cart-count class="absolute top-1 right-1 h-4 min-w-4 items-center justify-center rounded-full bg-[#141413] px-1 text-[10px] font-bold text-white {{ ($storeCartCount ?? 0) > 0 ? 'flex' : 'hidden' }}">{{ $storeCartCount ?? 0 }}</span>
                </a>
                <button type="button" id="mobile-menu-btn" class="rounded-full p-2.5 text-stone-700 transition hover:bg-stone-200/60 lg:hidden" aria-label="Open menu" aria-expanded="false">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <form action="{{ route('products.search') }}" method="get" class="relative mt-2.5 md:hidden">
            <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search kurtas, lawn, formals..." class="w-full rounded-full border border-stone-200 bg-white py-2 pr-4 pl-10 text-sm outline-none focus:border-[#B08D57]">
        </form>

        <nav class="mt-3 hidden items-center gap-8 border-t border-stone-200/70 pt-3 lg:flex">
            <a href="{{ route('products.index') }}" class="text-xs font-semibold tracking-[0.14em] text-stone-700 uppercase transition hover:text-[#B08D57]">Home</a>
            <div class="group relative">
                <button type="button" class="flex items-center gap-1.5 text-xs font-semibold tracking-[0.14em] text-stone-700 uppercase transition hover:text-[#B08D57]">
                    Collections
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="invisible absolute top-full left-0 z-20 mt-2.5 w-56 rounded-2xl border border-stone-200/80 bg-white p-1.5 opacity-0 shadow-xl transition-all duration-200 group-hover:visible group-hover:opacity-100">
                    @foreach ($storeCategories ?? [] as $category)
                        <a href="{{ route('products.category', $category->slug) }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-[#F3F1EC] hover:text-[#141413]">{{ $category->name }}</a>
                    @endforeach
                    <a href="{{ route('products.category', 'new-arrivals') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#B08D57] transition hover:bg-[#F3F1EC]">New Arrivals</a>
                </div>
            </div>
            <a href="{{ route('products.category', 'new-arrivals') }}" class="text-xs font-semibold tracking-[0.14em] text-stone-700 uppercase transition hover:text-[#B08D57]">New Arrivals</a>
            <a href="{{ route('products.category', 'formal-wear') }}" class="text-xs font-semibold tracking-[0.14em] text-stone-700 uppercase transition hover:text-[#B08D57]">Formals</a>
            <a href="{{ route('about') }}" class="text-xs font-semibold tracking-[0.14em] text-stone-700 uppercase transition hover:text-[#B08D57]">Atelier</a>
            <a href="{{ route('blog.index') }}" class="text-xs font-semibold tracking-[0.14em] text-stone-700 uppercase transition hover:text-[#B08D57]">Blog</a>
            <a href="{{ route('contact') }}" class="text-xs font-semibold tracking-[0.14em] text-stone-700 uppercase transition hover:text-[#B08D57]">Contact</a>
        </nav>
    </div>
</header>

<div id="mobile-drawer" class="fixed inset-0 z-[70] hidden lg:hidden">
        <div id="mobile-drawer-backdrop" class="absolute inset-0 bg-[#141413]/50 backdrop-blur-xs"></div>
        <div class="absolute top-0 right-0 flex h-full w-[min(100%,21rem)] flex-col bg-[#FAF9F6] shadow-2xl">
            <div class="flex items-center justify-between border-b border-stone-200 px-5 py-4">
                <span class="font-display text-lg font-semibold text-[#141413]">Menu</span>
                <button type="button" id="mobile-menu-close" class="rounded-full p-2 text-stone-600 hover:bg-stone-200/60" aria-label="Close menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="flex-1 space-y-1 overflow-y-auto p-5">
                <a href="{{ route('products.index') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#141413] hover:bg-[#F3F1EC]">Home</a>
                <p class="px-3.5 pt-4 pb-1.5 text-[11px] font-bold tracking-[0.16em] text-stone-400 uppercase">Collections</p>
                @foreach ($storeCategories ?? [] as $category)
                    <a href="{{ route('products.category', $category->slug) }}" class="block rounded-xl px-3.5 py-2 text-sm text-stone-700 hover:bg-[#F3F1EC]">{{ $category->name }}</a>
                @endforeach
                <a href="{{ route('products.category', 'new-arrivals') }}" class="block rounded-xl px-3.5 py-2 text-sm font-medium text-[#B08D57] hover:bg-[#F3F1EC]">New Arrivals</a>
                <div class="my-3 border-t border-stone-200"></div>
                <a href="{{ route('about') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#141413] hover:bg-[#F3F1EC]">About</a>
                <a href="{{ route('blog.index') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#141413] hover:bg-[#F3F1EC]">Blog</a>
                <a href="{{ route('contact') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#141413] hover:bg-[#F3F1EC]">Contact</a>
            </nav>
            <div class="space-y-2.5 border-t border-stone-200 bg-white p-5">
                @guest
                    <a href="{{ route('login') }}" class="block rounded-full bg-[#141413] py-3 text-center text-xs font-semibold tracking-wider text-white uppercase">Login</a>
                    <a href="{{ route('register') }}" class="block rounded-full border border-stone-300 py-3 text-center text-xs font-semibold tracking-wider text-[#141413] uppercase">Create account</a>
                @endguest
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-full border border-[#B08D57] py-3 text-center text-xs font-semibold tracking-wider text-[#B08D57] uppercase">Admin</a>
                    @endif
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('profile') }}" class="block rounded-full bg-[#141413] py-3 text-center text-xs font-semibold tracking-wider text-white uppercase">Profile</a>
                        <a href="{{ route('orders.index') }}" class="block rounded-full border border-stone-300 py-3 text-center text-xs font-semibold tracking-wider text-[#141413] uppercase">My Orders</a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-full border border-rose-200 py-3 text-xs font-semibold tracking-wider text-rose-700 uppercase">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
