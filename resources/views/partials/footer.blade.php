<footer class="bg-[#141413] text-[#FAF9F6]">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 md:grid-cols-4">
            <div class="space-y-4">
                @include('partials.logo', ['onDark' => true])
                <p class="max-w-xs text-sm leading-relaxed text-stone-400">
                    Timeless Pakistani craftsmanship meets contemporary editorial silhouettes. Designed in Lahore for the modern wardrobe.
                </p>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold tracking-[0.18em] text-[#B08D57] uppercase">Client Care</h4>
                <ul class="space-y-2.5 text-sm text-stone-400">
                    <li><a href="{{ route('about') }}" class="transition hover:text-white">Our Atelier</a></li>
                    <li><a href="{{ route('contact') }}" class="transition hover:text-white">Contact Us</a></li>
                    <li><a href="{{ route('size-guide') }}" class="transition hover:text-white">Size Guide</a></li>
                    <li><a href="{{ route('shipping') }}" class="transition hover:text-white">Shipping &amp; Delivery</a></li>
                    <li><a href="{{ route('returns') }}" class="transition hover:text-white">Returns &amp; Exchanges</a></li>
                </ul>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold tracking-[0.18em] text-[#B08D57] uppercase">Collections</h4>
                <ul class="space-y-2.5 text-sm text-stone-400">
                    <li><a href="{{ route('products.category', 'new-arrivals') }}" class="transition hover:text-white">New Arrivals</a></li>
                    <li><a href="{{ route('products.category', 'kurtas-kurtis') }}" class="transition hover:text-white">Kurtas &amp; Kurtis</a></li>
                    <li><a href="{{ route('products.category', 'lawn-suits') }}" class="transition hover:text-white">Lawn Suits</a></li>
                    <li><a href="{{ route('products.category', 'formal-wear') }}" class="transition hover:text-white">Formal Wear</a></li>
                    <li><a href="{{ route('products.category', 'accessories') }}" class="transition hover:text-white">Accessories</a></li>
                </ul>
            </div>
            <div>
                <h4 class="mb-4 text-xs font-bold tracking-[0.18em] text-[#B08D57] uppercase">Atelier &amp; Support</h4>
                <div class="space-y-2.5 text-sm text-stone-400">
                    <p>Gulberg III, Lahore, Pakistan</p>
                    <p>+92 300 1234567</p>
                    <p>concierge@ruhcloth.com</p>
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
