@php
    $hasDiscount = $product['original_price'] > $product['price'];
@endphp

<article class="group relative flex w-full flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200/70 transition-all duration-300 hover:-translate-y-1 hover:ring-stone-300 hover:shadow-[0_24px_48px_-18px_rgba(20,20,19,0.14)]" data-product-card>
    {{-- Image Container --}}
    <div class="relative overflow-hidden bg-[#F3F1EC]">
        <a href="{{ route('products.show', $product['slug']) }}" class="block" data-card-gallery>
            <div class="scrollbar-hide flex aspect-[3/4] w-full overflow-x-auto scroll-smooth" data-card-scroller style="scroll-snap-type: x mandatory;">
                @foreach ($product['images'] as $image)
                    <img
                        src="{{ $image }}"
                        alt="{{ $product['name'] }}"
                        loading="lazy"
                        class="h-full w-full flex-shrink-0 object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                        style="scroll-snap-align: start;"
                    >
                @endforeach
            </div>
        </a>

        {{-- Top Left Badges --}}
        <div class="pointer-events-none absolute top-3 left-3 flex flex-col gap-1.5">
            @if ($product['is_new'])
                <span class="rounded-full bg-[#141413]/85 px-2.5 py-0.5 text-[10px] font-semibold tracking-[0.14em] text-[#FAF9F6] uppercase backdrop-blur-md">New</span>
            @endif
            @if ($product['is_bestseller'])
                <span class="rounded-full bg-[#B08D57]/90 px-2.5 py-0.5 text-[10px] font-semibold tracking-[0.14em] text-white uppercase backdrop-blur-md">Featured</span>
            @endif
            @if ($product['discount'] > 0)
                <span class="rounded-full bg-rose-700/90 px-2.5 py-0.5 text-[10px] font-semibold tracking-[0.14em] text-white uppercase backdrop-blur-md">-{{ $product['discount'] }}%</span>
            @endif
        </div>

        {{-- Wishlist Button --}}
        @php $saved = in_array($product['id'], $storeFavoriteIds ?? [], true); @endphp
        <button
            type="button"
            class="absolute top-3 right-3 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 shadow-xs backdrop-blur-md transition duration-200 hover:scale-110 hover:bg-white {{ $saved ? 'text-rose-600' : 'text-stone-700 hover:text-[#141413]' }}"
            data-toggle-fav
            data-product-id="{{ $product['id'] }}"
            aria-label="{{ $saved ? 'Remove from favorites' : 'Add to favorites' }}"
        >
            <svg class="h-4 w-4" data-heart-icon fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/></svg>
        </button>

        {{-- Quick Add Overlay (Desktop hover) --}}
        <div class="pointer-events-none absolute inset-x-3 bottom-3 hidden md:block">
            <button
                type="button"
                class="pointer-events-auto flex h-10 w-full translate-y-2 items-center justify-center rounded-full bg-[#141413]/95 text-[11px] font-semibold tracking-[0.16em] text-[#FAF9F6] uppercase opacity-0 shadow-lg backdrop-blur-md transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 hover:bg-[#B08D57] hover:text-[#141413] disabled:cursor-not-allowed disabled:opacity-50"
                data-add-to-cart
                data-variant-id="{{ $product['default_variant_id'] }}"
                @disabled(! $product['in_stock'] || ! $product['default_variant_id'])
            >
                {{ $product['in_stock'] ? 'Quick Add to Bag' : 'Sold Out' }}
            </button>
        </div>
    </div>

    {{-- Card Body --}}
    <div class="flex flex-1 flex-col justify-between p-3.5 sm:p-4">
        <div>
            <a href="{{ route('products.show', $product['slug']) }}" class="block">
                <h3 class="line-clamp-2 text-[13px] font-medium leading-snug text-[#141413] transition group-hover:text-[#B08D57] sm:text-sm">
                    {{ $product['name'] }}
                </h3>
            </a>
        </div>

        <div class="mt-2.5 flex items-center justify-between gap-2">
            <div class="flex flex-wrap items-baseline gap-1.5">
                <span class="text-sm font-bold text-[#141413] sm:text-base">₨{{ number_format($product['price']) }}</span>
                @if ($hasDiscount)
                    <span class="text-xs text-stone-400 line-through">₨{{ number_format($product['original_price']) }}</span>
                @endif
            </div>

            <div class="flex items-center gap-1.5 text-[11px] font-medium {{ $product['in_stock'] ? 'text-emerald-700' : 'text-stone-400' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $product['in_stock'] ? 'bg-emerald-600' : 'bg-stone-400' }}"></span>
                <span>{{ $product['in_stock'] ? 'In Stock' : 'Sold Out' }}</span>
            </div>
        </div>

        {{-- Mobile Add to Bag Button --}}
        <button
            type="button"
            class="mt-3 flex h-9 w-full items-center justify-center rounded-full bg-[#141413] text-[11px] font-semibold tracking-[0.14em] text-[#FAF9F6] uppercase transition active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-50 md:hidden"
            data-add-to-cart
            data-variant-id="{{ $product['default_variant_id'] }}"
            @disabled(! $product['in_stock'] || ! $product['default_variant_id'])
        >
            {{ $product['in_stock'] ? 'Add to Bag' : 'Sold Out' }}
        </button>
    </div>
</article>
