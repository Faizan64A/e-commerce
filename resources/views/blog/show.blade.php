@extends('layouts.store')

@section('title', $post->seoTitle())
@section('meta_description', $post->seoDescription())
@section('canonical', $post->seoUrl())
@section('og_type', 'article')
@section('whatsapp_message', 'Assalam-o-Alaikum Revecart! I was reading this blog: '.$post->title.' ('.url()->current().')')
@if ($post->ogImage())
    @section('og_image', $post->ogImage())
@endif
@push('head')
    @if ($post->published_at)
        <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">
    @endif
    <meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}">
    <meta property="article:author" content="{{ $post->author_name }}">
@endpush

@push('schema')
@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => $post->seoDescription(),
        'image' => array_values(array_filter([$post->cover_image])),
        'datePublished' => optional($post->published_at)?->toAtomString(),
        'dateModified' => optional($post->updated_at)?->toAtomString(),
        'author' => [
            '@type' => 'Person',
            'name' => $post->author_name,
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Revecart',
            'url' => url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('favicon.svg'),
            ],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $post->seoUrl(),
        ],
        'wordCount' => str_word_count(strip_tags($post->body)),
        'timeRequired' => 'PT'.$post->reading_time_minutes.'M',
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => $post->seoUrl()],
        ],
    ];
    $shareUrl = $post->seoUrl();
    $shareText = $post->title;
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<article class="blog-detail pb-16 sm:pb-20">
    <div class="site-container pt-5 sm:pt-8">
        <nav class="blog-crumb" aria-label="Breadcrumb">
            <a href="{{ route('products.index') }}">Home</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('blog.index') }}">Blog</a>
            <span aria-hidden="true">/</span>
            <span class="blog-crumb-current">{{ $post->title }}</span>
        </nav>

        @if ($post->cover_image)
            <div class="blog-hero">
                <img src="{{ $post->cover_image }}" alt="{{ $post->cover_alt ?: $post->title }}" width="1400" height="780">
                <div class="blog-hero-intro">
                    <h1>{{ $post->title }}</h1>
                    <div class="blog-hero-meta">
                        <span>Blog</span>
                        <span class="blog-hero-meta-sep" aria-hidden="true"></span>
                        <span>{{ $post->reading_time_minutes }} Min Read</span>
                        <span class="blog-hero-meta-sep" aria-hidden="true"></span>
                        <time datetime="{{ optional($post->published_at)?->toDateString() }}">{{ optional($post->published_at)->format('d/m/Y') }}</time>
                    </div>
                </div>
            </div>
        @else
            <div class="blog-hero-plain">
                <h1>{{ $post->title }}</h1>
                <div class="blog-hero-meta">
                    <span>Blog</span>
                    <span class="blog-hero-meta-sep" aria-hidden="true"></span>
                    <span>{{ $post->reading_time_minutes }} Min Read</span>
                    <span class="blog-hero-meta-sep" aria-hidden="true"></span>
                    <time datetime="{{ optional($post->published_at)?->toDateString() }}">{{ optional($post->published_at)->format('d/m/Y') }}</time>
                </div>
            </div>
        @endif

        <div class="blog-layout">
            <aside class="blog-sidebar blog-sidebar-left">
                @if (count($outline) > 0)
                    <div class="blog-toc-card">
                        <h2 class="blog-card-title">Content</h2>
                        <ol class="blog-toc">
                            @foreach ($outline as $item)
                                <li class="{{ $item['level'] === 3 ? 'is-sub' : '' }}">
                                    <a href="#{{ $item['id'] }}">{{ $item['text'] }}</a>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                <div class="blog-share-card">
                    <h2 class="blog-card-title blog-card-title-sm">Share this Article</h2>
                    <div class="blog-share-icons">
                        <a href="https://wa.me/?text={{ urlencode($shareText.' '.$shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.82 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.01-2.42c.27-.29.58-.36.77-.36h.56c.18 0 .42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.19-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.19.73-.85.92-1.14.19-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/></svg>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14 8h3V5h-3c-2.76 0-5 2.24-5 5v2H7v3h2v7h3v-7h3.1l.9-3H12v-2c0-.55.45-1 1-1Z"/></svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareText) }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M18.244 2H21.5l-6.66 7.61L22.5 22h-6.59l-5.16-6.74L4.9 22H1.64l7.13-8.15L1.5 2h6.74l4.66 6.17L18.244 2Zm-1.16 18.07h1.83L7.01 3.83H5.05l12.03 16.24Z"/></svg>
                        </a>
                        <button type="button" data-copy-link="{{ $shareUrl }}" aria-label="Copy link">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M10 13a5 5 0 0 0 7.07 0l1.41-1.41a5 5 0 0 0-7.07-7.07L10 5.93M14 11a5 5 0 0 0-7.07 0L5.52 12.41a5 5 0 0 0 7.07 7.07L14 18.07"/></svg>
                        </button>
                    </div>
                </div>
            </aside>

            <div class="blog-main">
                @if ($post->excerpt)
                    <p class="blog-lead">{{ $post->excerpt }}</p>
                @endif
                <div class="blog-prose">
                    {!! $body !!}
                </div>
            </div>

            <aside class="blog-sidebar blog-sidebar-right">
                @if ($related->isNotEmpty())
                    <div class="blog-recent-card">
                        <h2 class="blog-card-title">Recent blogs</h2>
                        <div class="blog-recent-list">
                            @foreach ($related as $item)
                                <a href="{{ route('blog.show', $item->slug) }}" class="blog-recent-item">
                                    @if ($item->cover_image)
                                        <img src="{{ $item->cover_image }}" alt="{{ $item->cover_alt ?: $item->title }}">
                                    @endif
                                    <span>
                                        <span class="blog-recent-date">{{ optional($item->published_at)->format('d M Y') }}</span>
                                        <span class="blog-recent-title">{{ $item->title }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('blog.index') }}" class="blog-recent-all">All blogs →</a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</article>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-copy-link]').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.getAttribute('data-copy-link');
            try {
                await navigator.clipboard.writeText(url);
                button.classList.add('is-copied');
            } catch (error) {
                window.prompt('Copy link', url);
            }
        });
    });

    const tocLinks = [...document.querySelectorAll('.blog-toc a')];
    const headings = tocLinks
        .map((link) => document.getElementById(link.getAttribute('href').slice(1)))
        .filter(Boolean);

    if (tocLinks.length && headings.length && 'IntersectionObserver' in window) {
        const setActive = (id) => {
            tocLinks.forEach((link) => {
                link.parentElement.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
            });
        };
        const observer = new IntersectionObserver((entries) => {
            const visible = entries
                .filter((entry) => entry.isIntersecting)
                .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
            if (visible?.target?.id) {
                setActive(visible.target.id);
            }
        }, { rootMargin: '-20% 0px -65% 0px', threshold: [0, 0.25, 1] });
        headings.forEach((heading) => observer.observe(heading));
    }
</script>
@endpush
