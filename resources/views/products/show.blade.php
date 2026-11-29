@extends('layouts.store')

@section('title', $product['name'].' — Revecart')
@section('whatsapp_message', 'Assalam-o-Alaikum Revecart! I have a question about this product: '.$product['name'].' ('.url()->current().')')
@section('meta_description', str($product['description'] ?? $product['name'])->squish()->limit(155)->toString())
@section('og_type', 'product')
@if (!empty($product['images'][0]))
    @section('og_image', $product['images'][0])
@endif

@push('schema')
@php
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product['name'],
        'description' => str($product['description'] ?? $product['name'])->squish()->toString(),
        'image' => $product['images'] ?? [],
        'sku' => $product['slug'],
        'brand' => [
            '@type' => 'Brand',
            'name' => 'Revecart',
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => url()->current(),
            'priceCurrency' => 'PKR',
            'price' => $product['price'],
            'availability' => ($product['in_stock'] ?? true) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ],
    ];
    if (!empty($product['review_count']) && $product['review_count'] > 0) {
        $productSchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => $product['rating'],
            'reviewCount' => $product['review_count'],
        ];
    }
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => route('products.index'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $product['name'],
                'item' => url()->current(),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $hasDiscount = $product['original_price'] > $product['price'];
    $saveAmount = $product['original_price'] - $product['price'];
    $reviews = $product['review_list'];
@endphp

<div class="min-h-screen bg-[#FAF9F6]" data-product-detail data-variants='@json($product['variants'])'>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <div class="mb-6 flex min-w-0 items-center gap-2 text-xs text-stone-500 sm:mb-8 sm:text-sm">
            <a href="{{ route('products.index') }}" class="inline-flex shrink-0 items-center font-medium transition hover:text-[#141413]">
                <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Collection
            </a>
            <span class="shrink-0 text-stone-300">/</span>
            <span class="truncate font-medium text-[#141413]">{{ $product['name'] }}</span>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-14">
            {{-- Gallery --}}
            <div class="space-y-4">
                <div class="group relative overflow-hidden rounded-2xl border border-stone-200/80 bg-[#F3F1EC] sm:rounded-3xl">
                    <div class="relative h-80 sm:h-[440px] md:h-[540px]">
                        <img
                            id="main-product-image"
                            src="{{ $product['images'][0] }}"
                            alt="{{ $product['name'] }}"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                        >
                        @if (count($product['images']) > 1)
                            <button type="button" id="prev-image" class="absolute top-1/2 left-3 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-[#141413] shadow-sm backdrop-blur-xs transition hover:bg-white sm:left-4 sm:h-11 sm:w-11">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                            <button type="button" id="next-image" class="absolute top-1/2 right-3 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-[#141413] shadow-sm backdrop-blur-xs transition hover:bg-white sm:right-4 sm:h-11 sm:w-11">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        @endif

                        <div class="absolute top-4 left-4 flex flex-col gap-2 sm:top-5 sm:left-5">
                            @if ($product['is_new'])
                                <span class="rounded-full bg-[#141413]/90 px-3 py-1 text-[11px] font-semibold tracking-wider text-[#FAF9F6] uppercase">New Arrival</span>
                            @endif
                            @if ($product['is_bestseller'])
                                <span class="rounded-full bg-[#B08D57]/95 px-3 py-1 text-[11px] font-semibold tracking-wider text-white uppercase">Bestseller</span>
                            @endif
                            @if ($product['discount'] > 0)
                                <span class="rounded-full bg-rose-700/95 px-3 py-1 text-[11px] font-semibold tracking-wider text-white uppercase">-{{ $product['discount'] }}% Off</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="scrollbar-hide flex gap-3 overflow-x-auto pb-1">
                    @foreach ($product['images'] as $index => $image)
                        <button
                            type="button"
                            class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-xl border-2 transition-all duration-200 {{ $index === 0 ? 'border-[#141413] ring-2 ring-[#B08D57]/30' : 'border-stone-200 hover:border-stone-400' }}"
                            data-thumb
                            data-index="{{ $index }}"
                            data-src="{{ $image }}"
                        >
                            <img src="{{ $image }}" alt="{{ $product['name'] }} {{ $index + 1 }}" class="h-full w-full object-cover">
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Product Info --}}
            <div class="flex flex-col justify-center space-y-6">
                <div class="flex w-fit items-center gap-2.5 rounded-full border border-stone-200 bg-white px-4 py-1.5">
                    <div class="flex items-center gap-0.5">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="h-4 w-4 {{ $i <= $product['rating'] ? 'text-[#B08D57]' : 'text-stone-200' }}" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        @endfor
                    </div>
                    <span class="text-xs font-semibold text-stone-600">{{ $product['rating'] }} ({{ $product['reviews'] }} reviews)</span>
                </div>

                <h1 class="font-display text-3xl leading-tight font-semibold text-[#141413] sm:text-4xl">{{ $product['name'] }}</h1>

                <div class="flex flex-wrap items-baseline gap-4 border-b border-stone-200/80 pb-6">
                    <span id="price-current" class="text-3xl font-bold tracking-tight text-[#141413]">
                        ₨{{ number_format($product['price']) }}
                    </span>
                    <span id="price-compare" class="text-lg text-stone-400 line-through {{ $hasDiscount ? '' : 'hidden' }}">₨{{ number_format($product['original_price']) }}</span>
                    <span id="price-save" class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 {{ $hasDiscount ? '' : 'hidden' }}">
                        Save ₨{{ number_format($saveAmount) }}
                    </span>
                </div>

                <div class="flex items-center gap-2.5 text-sm">
                    <span id="stock-dot" class="h-2 w-2 rounded-full {{ $product['in_stock'] ? 'bg-emerald-600' : 'bg-rose-600' }}"></span>
                    <span id="stock-label" class="font-medium text-stone-700">{{ $product['in_stock'] ? 'In Stock — Ready to Ship' : 'Currently Out of Stock' }}</span>
                </div>

                @if (count($product['colors']) > 1 || $product['colors'] !== ['One Size'])
                    <div class="space-y-2.5">
                        <h3 class="text-xs font-bold tracking-[0.16em] text-stone-500 uppercase">Color · <span id="selected-color">{{ $product['colors'][0] ?? '' }}</span></h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($product['colors'] as $color)
                                <button type="button" class="rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold text-[#141413] transition hover:border-[#141413]" data-color-option="{{ $color }}">{{ $color }}</button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="space-y-2.5">
                    <h3 class="text-xs font-bold tracking-[0.16em] text-stone-500 uppercase">Size · <span id="selected-size">{{ $product['sizes'][0] ?? '' }}</span></h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product['sizes'] as $size)
                            <button type="button" class="min-w-12 rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold text-[#141413] transition hover:border-[#141413] disabled:cursor-not-allowed disabled:opacity-40" data-size-option="{{ $size }}">{{ $size }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2.5">
                    <h3 class="text-xs font-bold tracking-[0.16em] text-stone-500 uppercase">Quantity</h3>
                    <div class="inline-flex items-center rounded-full border border-stone-300 bg-white p-1">
                        <button type="button" id="qty-minus" class="flex h-9 w-9 items-center justify-center rounded-full text-stone-700 transition hover:bg-stone-100">−</button>
                        <span id="qty-value" class="min-w-[3rem] text-center text-sm font-bold text-[#141413]">1</span>
                        <button type="button" id="qty-plus" class="flex h-9 w-9 items-center justify-center rounded-full text-stone-700 transition hover:bg-stone-100">+</button>
                    </div>
                </div>

                <div class="space-y-3 pt-2">
                    <button
                        type="button"
                        id="buy-now"
                        class="flex h-13 w-full items-center justify-center rounded-full bg-[#B08D57] text-xs font-bold tracking-[0.16em] text-[#141413] uppercase transition hover:bg-[#c4a068]"
                    >
                        Buy Now — ₨<span data-buy-total>{{ number_format($product['price']) }}</span>
                    </button>
                    <button
                        type="button"
                        class="flex h-12 w-full items-center justify-center rounded-full bg-[#141413] text-xs font-semibold tracking-[0.16em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927] disabled:cursor-not-allowed disabled:opacity-50"
                        data-add-to-cart
                        data-variant-id="{{ $product['default_variant_id'] }}"
                        data-quantity="1"
                    >
                        Add to Bag
                    </button>
                    @php $saved = in_array($product['id'], $storeFavoriteIds ?? [], true); @endphp
                    <button
                        type="button"
                        id="wishlist-btn"
                        class="flex h-11 w-full items-center justify-center rounded-full border text-xs font-semibold tracking-[0.14em] uppercase transition {{ $saved ? 'border-rose-600 bg-rose-600 text-white' : 'border-stone-300 bg-white text-[#141413] hover:border-[#141413]' }}"
                        data-toggle-fav
                        data-product-id="{{ $product['id'] }}"
                    >
                        {{ $saved ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-stone-200/80 pt-6 sm:grid-cols-3">
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-3.5">
                        <div class="text-xs font-bold tracking-wide text-[#141413] uppercase">Free Shipping</div>
                        <div class="mt-0.5 text-xs text-stone-500">Orders over ₨2,000</div>
                    </div>
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-3.5">
                        <div class="text-xs font-bold tracking-wide text-[#141413] uppercase">Easy Returns</div>
                        <div class="mt-0.5 text-xs text-stone-500">7-day exchange policy</div>
                    </div>
                    <div class="rounded-2xl border border-stone-200/80 bg-white p-3.5">
                        <div class="text-xs font-bold tracking-wide text-[#141413] uppercase">Secure Checkout</div>
                        <div class="mt-0.5 text-xs text-stone-500">COD &amp; Card accepted</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Description & Reviews --}}
        <div class="mt-16">
            <div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
                <div class="flex border-b border-stone-200">
                    <button type="button" class="tab-btn flex-1 border-b-2 border-[#141413] bg-[#FAF9F6] py-4 px-6 text-center text-xs font-bold tracking-[0.16em] text-[#141413] uppercase" data-tab="description">Description</button>
                    <button type="button" class="tab-btn flex-1 py-4 px-6 text-center text-xs font-bold tracking-[0.16em] text-stone-500 uppercase transition hover:text-[#141413]" data-tab="reviews">Reviews (<span id="review-count">{{ $product['reviews'] }}</span>)</button>
                </div>
                <div class="p-6 sm:p-8">
                    <div id="tab-description" class="tab-panel">
                        <p class="max-w-3xl text-base leading-relaxed text-stone-700">{{ $product['description'] }}</p>
                    </div>
                    <div id="tab-reviews" class="tab-panel hidden space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <h4 class="font-display text-2xl font-semibold text-[#141413]">Customer Reviews</h4>
                        </div>
                        @auth
                            <form method="POST" action="{{ route('reviews.store', $product['id']) }}" class="space-y-3 rounded-2xl border border-stone-200 bg-[#FAF9F6] p-5">
                                @csrf
                                @include('partials.alerts')
                                <div class="grid gap-3 sm:grid-cols-[140px_1fr]">
                                    <select name="rating" required class="rounded-xl border border-stone-200 bg-white px-3 py-3 text-sm">
                                        <option value="">Rating</option>
                                        @for ($star = 5; $star >= 1; $star--)
                                            <option value="{{ $star }}" @selected((int) old('rating') === $star)>{{ $star }} star{{ $star > 1 ? 's' : '' }}</option>
                                        @endfor
                                    </select>
                                    <textarea name="comment" required rows="3" placeholder="How was the fabric, fit, and finish?" class="rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm">{{ old('comment') }}</textarea>
                                </div>
                                <button type="submit" class="rounded-full bg-[#141413] px-5 py-2.5 text-xs font-semibold tracking-wider text-white uppercase transition hover:bg-[#2A2927]">Publish Review</button>
                            </form>
                        @else
                            <p class="text-sm text-stone-500"><a href="{{ route('login') }}" class="font-semibold text-[#141413] underline decoration-[#B08D57] underline-offset-4">Sign in</a> to write a review. Guests can still order without an account.</p>
                        @endauth
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach ($reviews as $review)
                                <div class="rounded-2xl border border-stone-200/80 bg-[#FAF9F6] p-5">
                                    <div class="mb-3 flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#141413] text-xs font-bold text-[#FAF9F6]">
                                                {{ substr($review['name'], 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-[#141413]">{{ $review['name'] }}</div>
                                                <div class="text-xs text-stone-500">{{ $review['date'] }}</div>
                                            </div>
                                        </div>
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Verified</span>
                                    </div>
                                    <div class="mb-2.5 flex items-center gap-0.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="h-3.5 w-3.5 {{ $i <= $review['rating'] ? 'text-[#B08D57]' : 'text-stone-200' }}" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                        @endfor
                                    </div>
                                    <p class="text-sm leading-relaxed text-stone-600">{{ $review['comment'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        <div class="mt-16">
            <h3 class="mb-8 text-center font-display text-2xl font-semibold text-[#141413] sm:text-3xl">You May Also Like</h3>
            <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3">
                @foreach ($relatedProducts as $related)
                    @include('partials.product-card', ['product' => $related])
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
