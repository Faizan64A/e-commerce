@foreach ($posts as $post)
    <a href="{{ route('blog.show', $post->slug) }}" class="group overflow-hidden rounded-3xl border border-stone-200/80 bg-white shadow-sm transition hover:border-[#B08D57]/40">
        <div class="aspect-[16/10] overflow-hidden bg-stone-200">
            @if ($post->cover_image)
                <img src="{{ $post->cover_image }}" alt="{{ $post->cover_alt ?: $post->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" width="640" height="400">
            @endif
        </div>
        <div class="p-5">
            <p class="text-[11px] font-semibold tracking-[0.16em] text-[#B08D57] uppercase">
                {{ optional($post->published_at)->format('d M Y') }} · {{ $post->reading_time_minutes }} min read
            </p>
            <h2 class="font-display mt-2 text-xl font-semibold text-[#141413] group-hover:text-[#8E6F40]">{{ $post->title }}</h2>
            @if ($post->excerpt)
                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-500">{{ $post->excerpt }}</p>
            @endif
        </div>
    </a>
@endforeach
