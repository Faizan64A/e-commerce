<footer class="bg-[#141413] text-[#FAF9F6]">
    <div class="site-container py-14 sm:py-18">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 md:grid-cols-4">
            <div class="space-y-4">
                @include('partials.logo', ['onDark' => true])
                <p class="max-w-xs text-sm leading-relaxed text-stone-400">
                    Curated fashion, everyday essentials, and timeless style delivered across Pakistan with care.
                </p>
                <div class="flex items-center gap-2.5 pt-1">
                    <a href="https://www.instagram.com/revecart" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-stone-400 transition hover:border-[#B08D57] hover:text-[#B08D57]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/revecart" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-stone-400 transition hover:border-[#B08D57] hover:text-[#B08D57]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M14 8h3V5h-3c-2.76 0-5 2.24-5 5v2H7v3h2v7h3v-7h3.1l.9-3H12v-2c0-.55.45-1 1-1Z" />
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/@revecart" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-stone-400 transition hover:border-[#B08D57] hover:text-[#B08D57]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.3-.04.6-.04.88.05V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1.04-.1Z" />
                        </svg>
                    </a>
                </div>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold tracking-[0.18em] text-[#B08D57] uppercase">Client Care</h4>
                <ul class="space-y-2.5 text-sm text-stone-400">
                    <li><a href="{{ route('orders.track') }}" class="transition hover:text-white">Track Order</a></li>
                    <li><a href="{{ route('about') }}" class="transition hover:text-white">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="transition hover:text-white">Contact Us</a></li>
                    <li><a href="{{ route('blog.index') }}" class="transition hover:text-white">Blog</a></li>
                    <!-- <li><a href="{{ route('size-guide') }}" class="transition hover:text-white">Size Guide</a></li> -->
                    <li><a href="{{ route('returns') }}" class="transition hover:text-white">Returns &amp; Exchanges</a></li>
                </ul>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold tracking-[0.18em] text-[#B08D57] uppercase">Collections</h4>
                <ul class="space-y-2.5 text-sm text-stone-400">
                    <li><a href="{{ route('products.category', 'new-arrivals') }}" class="transition hover:text-white">New Arrivals</a></li>
                    @foreach (($storeCategories ?? collect())->take(4) as $category)
                        <li><a href="{{ route('products.category', $category->slug) }}" class="transition hover:text-white">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold tracking-[0.18em] text-[#B08D57] uppercase">Store &amp; Support</h4>
                <div class="space-y-2.5 text-sm text-stone-400">
                    <p>Lahore, Pakistan</p>
                    <p><a href="https://wa.me/923084290520" target="_blank" rel="noopener noreferrer" class="transition hover:text-white">+92 308 4290520</a></p>
                    <p><a href="mailto:support@revecart.com" class="transition hover:text-white">support@revecart.com</a></p>
                </div>
            </div>
        </div>
        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 md:flex-row">
            <p class="text-xs tracking-wide text-stone-500">© {{ date('Y') }} Revecart. All rights reserved.</p>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="{{ route('privacy') }}" class="text-xs text-stone-500 transition hover:text-stone-300">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="text-xs text-stone-500 transition hover:text-stone-300">Terms of Service</a>
                <a href="{{ route('cookies') }}" class="text-xs text-stone-500 transition hover:text-stone-300">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
