@extends('layouts.store')

@section('title', $title.' — Revecart')
@section('meta_description', $intro)

@section('content')
<div class="min-h-screen bg-[#FAF9F6]">
    {{-- Header Banner --}}
    <section class="bg-[#141413] py-14 text-[#FAF9F6] sm:py-18">
        <div class="site-container">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Revecart Legal</p>
                    <h1 class="mt-2 font-display text-3xl font-bold tracking-tight sm:text-5xl">{{ $title }}</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-stone-300 sm:text-base">{{ $intro }}</p>
                </div>
                <span class="rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-xs font-medium text-stone-300">
                    Updated {{ $updatedAt ?? 'November 2026' }}
                </span>
            </div>

            <div class="mt-8 flex flex-wrap gap-2.5">
                <a href="{{ route('privacy') }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('privacy') ? 'bg-[#B08D57] text-[#141413]' : 'border border-white/15 text-stone-300 hover:border-white/40 hover:text-white' }}">
                    Privacy Policy
                </a>
                <a href="{{ route('terms') }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('terms') ? 'bg-[#B08D57] text-[#141413]' : 'border border-white/15 text-stone-300 hover:border-white/40 hover:text-white' }}">
                    Terms of Service
                </a>
                <a href="{{ route('cookies') }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request()->routeIs('cookies') ? 'bg-[#B08D57] text-[#141413]' : 'border border-white/15 text-stone-300 hover:border-white/40 hover:text-white' }}">
                    Cookie Policy
                </a>
            </div>
        </div>
    </section>

    {{-- Content --}}
    <section class="site-container py-12 sm:py-16">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Quick Contents --}}
            <aside class="lg:col-span-4">
                <div class="sticky top-24 rounded-3xl border border-stone-200/80 bg-white p-6">
                    <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">On This Page</p>
                    <nav class="mt-4 space-y-2">
                        @foreach ($sections as $index => $section)
                            <a href="#section-{{ $index + 1 }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-stone-600 transition hover:bg-[#FAF8F4] hover:text-[#141413]">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#F3F1EC] text-[11px] font-bold text-[#141413]">{{ $index + 1 }}</span>
                                <span class="font-medium">{{ $section['heading'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </aside>

            {{-- Policy Sections --}}
            <div class="space-y-6 lg:col-span-8">
                @foreach ($sections as $index => $section)
                    <article id="section-{{ $index + 1 }}" class="scroll-mt-24 rounded-3xl border border-stone-200/80 bg-white p-6 sm:p-8">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#141413] text-xs font-bold text-[#B08D57]">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h2 class="font-display text-xl font-semibold text-[#141413] sm:text-2xl">{{ $section['heading'] }}</h2>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-stone-600 sm:text-[15px]">{{ $section['body'] }}</p>

                        @if (! empty($section['points']))
                            <ul class="mt-4 space-y-2.5 border-t border-stone-100 pt-4">
                                @foreach ($section['points'] as $point)
                                    <li class="flex items-start gap-2.5 text-sm leading-relaxed text-stone-600">
                                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B08D57]"></span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach

                {{-- Support Callout --}}
                <div class="flex flex-col justify-between gap-4 rounded-3xl border border-[#B08D57]/30 bg-[#FAF8F4] p-6 sm:flex-row sm:items-center sm:p-8">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">Need Assistance?</p>
                        <h3 class="mt-1 font-display text-lg font-semibold text-[#141413]">Have questions about our policies?</h3>
                        <p class="mt-1 text-sm text-stone-600">Reach our support team at <a href="mailto:support@revecart.com" class="font-semibold text-[#141413] underline decoration-[#B08D57]">support@revecart.com</a>.</p>
                    </div>
                    <a href="{{ route('contact') }}" class="inline-flex shrink-0 items-center justify-center rounded-full bg-[#141413] px-6 py-3 text-xs font-bold tracking-[0.14em] text-white uppercase transition hover:bg-[#B08D57]">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
