@php
    $onDark = $onDark ?? false;
    $size = $size ?? 'md';
    $mark = $size === 'lg' ? 'h-12 w-12' : 'h-9 w-9 sm:h-10 sm:w-10';
    $word = $size === 'lg' ? 'text-2xl' : 'text-[17px] sm:text-xl';
@endphp

<a href="{{ route('products.index') }}" class="group inline-flex shrink-0 items-center gap-3 no-underline">
    <span class="relative flex {{ $mark }} items-center justify-center rounded-2xl border {{ $onDark ? 'border-[#B08D57]/50 bg-white/5' : 'border-[#141413] bg-[#141413]' }} shadow-sm transition duration-300 group-hover:border-[#B08D57]">
        <svg class="h-5 w-5 text-[#B08D57] sm:h-6 sm:w-6" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path d="M16 4 27 10.5v11L16 28 5 21.5v-11L16 4Z" class="opacity-35" />
            <path d="M12 21V11h5.5a3 3 0 0 1 0 6H12m4.5 0L20 21" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </span>
    <span class="leading-none">
        <span class="{{ $word }} font-display block font-bold tracking-[0.12em]">
            <span class="{{ $onDark ? 'text-[#FAF9F6]' : 'text-[#141413]' }}">REVE</span><span class="text-[#B08D57]">CART</span>
        </span>
        <span class="mt-1 hidden font-sans text-[8.5px] font-semibold tracking-[0.3em] uppercase {{ $onDark ? 'text-stone-400' : 'text-stone-500' }} sm:block">Curated Store</span>
    </span>
</a>
