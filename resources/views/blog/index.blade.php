@extends('layouts.store')

@section('title', 'Blog — Revecart')
@section('meta_description', 'Fashion notes from Revecart: pret styling, menswear, kids festive wear, jewelry, and nationwide delivery across Pakistan.')
@section('canonical', $posts->currentPage() > 1 ? route('blog.index', ['page' => $posts->currentPage()]) : route('blog.index'))
@section('og_type', 'website')

@push('schema')
@php
    $blogSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'Revecart Blog',
        'url' => route('blog.index'),
        'description' => 'Editorial guides on Pakistani pret, menswear, kidswear, jewelry, and delivery.',
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Revecart',
            'url' => url('/'),
        ],
        'blogPost' => $posts->map(fn ($post) => [
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'url' => route('blog.show', $post->slug),
            'datePublished' => optional($post->published_at)?->toAtomString(),
            'image' => $post->cover_image,
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($blogSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<section class="border-b border-stone-200/80 bg-[#141413] py-16 text-[#FAF9F6] sm:py-20">
    <div class="site-container text-center">
        <p class="mb-3 text-[11px] font-bold tracking-[0.24em] text-[#B08D57] uppercase">Blog</p>
        <h1 class="font-display text-4xl font-semibold tracking-tight sm:text-5xl">The Revecart Blog</h1>
        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-stone-300 sm:text-base">
            Styling notes, fabric advice, and how we ship across Pakistan — written for people who actually wear the clothes.
        </p>
    </div>
</section>

<div class="site-container py-12 sm:py-16">
    @if ($posts->isEmpty())
        <p class="text-center text-sm text-stone-500">New stories are on the way.</p>
    @else
        <div data-blog-grid class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @include('blog.partials.cards', ['posts' => $posts])
        </div>
        @if ($posts->hasMorePages())
            <div class="mt-10 flex justify-center">
                <button
                    type="button"
                    data-blog-more="{{ $posts->nextPageUrl() }}"
                    class="inline-flex min-w-[10.5rem] items-center justify-center rounded-full bg-[#141413] px-7 py-3 text-xs font-semibold tracking-[0.16em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]"
                >
                    View more
                </button>
            </div>
        @endif
    @endif
</div>
@endsection
