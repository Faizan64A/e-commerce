@php
    $activeTab = $activeTab ?? 'profile';
@endphp

<section class="border-b border-stone-200/80 bg-[#141413] text-[#FAF9F6]">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <p class="mb-2 text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Member Account</p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-[#FAF9F6] sm:text-4xl">
                    {{ $user->name }}
                </h1>
                <p class="mt-1.5 text-sm text-stone-400">{{ $user->email }}</p>
            </div>

            <nav class="flex flex-wrap items-center gap-2">
                <a href="{{ route('profile') }}" class="rounded-full px-5 py-2.5 text-xs font-semibold tracking-wider uppercase transition {{ $activeTab === 'profile' ? 'bg-[#B08D57] text-[#141413]' : 'border border-white/15 bg-white/5 text-stone-200 hover:border-[#B08D57]/60 hover:text-white' }}">
                    Profile &amp; Addresses
                </a>
                <a href="{{ route('orders.index') }}" class="rounded-full px-5 py-2.5 text-xs font-semibold tracking-wider uppercase transition {{ $activeTab === 'orders' ? 'bg-[#B08D57] text-[#141413]' : 'border border-white/15 bg-white/5 text-stone-200 hover:border-[#B08D57]/60 hover:text-white' }}">
                    My Orders
                </a>
                <a href="{{ route('favorites') }}" class="rounded-full border border-white/15 bg-white/5 px-5 py-2.5 text-xs font-semibold tracking-wider text-stone-200 uppercase transition hover:border-[#B08D57]/60 hover:text-white">
                    Wishlist
                </a>
            </nav>
        </div>
    </div>
</section>
