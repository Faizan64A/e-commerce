<section class="site-container py-4 sm:py-6">
    <div class="group relative overflow-hidden rounded-3xl bg-[#141413] text-[#FAF9F6] ring-1 ring-[#B08D57]/25 shadow-[0_24px_48px_-20px_rgba(20,20,19,0.35)]">
        @if (! empty($banner['image']))
            <img
                src="{{ $banner['image'] }}"
                alt="{{ $banner['title'] }}"
                loading="lazy"
                class="absolute inset-0 h-full w-full object-cover opacity-55 transition duration-700 group-hover:scale-[1.03]"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-[#141413]/95 via-[#141413]/75 to-[#141413]/25"></div>
        @else
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(176,141,87,0.3),transparent_55%)]"></div>
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(176,141,87,0.14),transparent_45%)]"></div>
        @endif

        <div class="relative flex min-h-[210px] flex-col items-start justify-between gap-6 px-6 py-10 sm:min-h-[250px] sm:px-10 sm:py-14 lg:flex-row lg:items-center lg:px-14">
            <div class="max-w-2xl">
                @if (! empty($banner['badge']))
                    <span class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#D4B483]/35 bg-[#B08D57]/15 px-3.5 py-1 text-[11px] font-semibold tracking-[0.18em] text-[#E5C99B] uppercase backdrop-blur-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#B08D57]"></span>
                        {{ $banner['badge'] }}
                    </span>
                @endif

                <h3 class="font-display text-2xl leading-tight font-semibold tracking-tight text-white sm:text-3xl lg:text-4xl">
                    {{ $banner['title'] }}
                </h3>

                @if (! empty($banner['description']))
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-stone-300 sm:text-base">
                        {{ $banner['description'] }}
                    </p>
                @endif
            </div>

            @if (! empty($banner['button_link']))
                <a
                    href="{{ $banner['button_link'] }}"
                    onclick="this.classList.add('is-clicked')"
                    class="group/btn inline-flex shrink-0 items-center gap-2 rounded-full bg-[#B08D57] px-7 py-3.5 text-xs font-semibold tracking-[0.14em] text-[#141413] uppercase shadow-lg shadow-[#B08D57]/20 transition duration-300 hover:-translate-y-0.5 hover:bg-[#FAF9F6] hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FAF9F6] active:scale-[0.98] [&.is-clicked]:bg-[#FAF9F6]"
                >
                    <span class="relative after:absolute after:-bottom-0.5 after:left-0 after:h-[1.5px] after:w-full after:origin-left after:scale-x-0 after:bg-[#141413] after:transition-transform after:duration-300 after:ease-out group-hover/btn:after:scale-x-100 group-active/btn:after:scale-x-100 group-focus-visible/btn:after:scale-x-100 group-[.is-clicked]/btn:after:scale-x-100">
                        {{ $banner['button_text'] ?: 'Shop Now' }}
                    </span>
                    <svg class="h-3.5 w-3.5 transition-transform duration-300 group-hover/btn:translate-x-1 group-[.is-clicked]/btn:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            @endif
        </div>
    </div>
</section>
