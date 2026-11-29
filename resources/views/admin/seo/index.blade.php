@extends('layouts.admin')

@section('title', 'SEO & Sitemap')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#141413]">SEO &amp; AI Discovery</h1>
            <p class="mt-1 text-sm text-stone-500">Generate static <code class="rounded bg-stone-100 px-1.5 py-0.5 text-xs">sitemap.xml</code> and <code class="rounded bg-stone-100 px-1.5 py-0.5 text-xs">llms.txt</code> files in <code class="rounded bg-stone-100 px-1.5 py-0.5 text-xs">public/</code>.</p>
        </div>

        <form method="POST" action="{{ route('admin.seo.generate') }}">
            @csrf
            <input type="hidden" name="target" value="all">
            <button type="submit" class="inline-flex items-center rounded-full bg-[#141413] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#B08D57]">
                Generate All Files
            </button>
        </form>
    </div>

    @if (session('status'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-[#141413]">XML Sitemap</h2>
                    <p class="mt-1 text-sm text-stone-500">Includes all active categories and product slug URLs.</p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $sitemapExists ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $sitemapExists ? 'Generated' : 'Dynamic Only' }}
                </span>
            </div>

            <div class="mt-4 space-y-1 text-xs text-stone-500">
                @if ($sitemapExists)
                    <p>Last generated: <span class="font-medium text-[#141413]">{{ $sitemapUpdatedAt }}</span></p>
                    <p>File size: <span class="font-medium text-[#141413]">{{ number_format($sitemapSize) }} bytes</span></p>
                @else
                    <p>Static file not generated yet (dynamic route <code class="rounded bg-stone-100 px-1">/sitemap.xml</code> is still active).</p>
                @endif
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <form method="POST" action="{{ route('admin.seo.generate') }}">
                    @csrf
                    <input type="hidden" name="target" value="sitemap">
                    <button type="submit" class="rounded-full bg-[#B08D57] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#9a7846]">
                        Generate sitemap.xml
                    </button>
                </form>
                <a href="{{ url('/sitemap.xml') }}" target="_blank" class="rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold text-[#141413] transition hover:border-[#141413]">
                    View /sitemap.xml
                </a>
            </div>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-[#141413]">AI Discovery (llms.txt)</h2>
                    <p class="mt-1 text-sm text-stone-500">Structured markdown index for AI crawlers and LLMs.</p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $llmsExists ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $llmsExists ? 'Generated' : 'Dynamic Only' }}
                </span>
            </div>

            <div class="mt-4 space-y-1 text-xs text-stone-500">
                @if ($llmsExists)
                    <p>Last generated: <span class="font-medium text-[#141413]">{{ $llmsUpdatedAt }}</span></p>
                    <p>File size: <span class="font-medium text-[#141413]">{{ number_format($llmsSize) }} bytes</span></p>
                @else
                    <p>Static file not generated yet (dynamic route <code class="rounded bg-stone-100 px-1">/llms.txt</code> is still active).</p>
                @endif
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <form method="POST" action="{{ route('admin.seo.generate') }}">
                    @csrf
                    <input type="hidden" name="target" value="llms">
                    <button type="submit" class="rounded-full bg-[#B08D57] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#9a7846]">
                        Generate llms.txt
                    </button>
                </form>
                <a href="{{ url('/llms.txt') }}" target="_blank" class="rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold text-[#141413] transition hover:border-[#141413]">
                    View /llms.txt
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
