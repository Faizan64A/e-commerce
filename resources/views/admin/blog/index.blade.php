@extends('layouts.admin')

@section('title', 'Blog')
@section('heading', 'Blog')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-stone-500">Published and draft blog posts</p>
    <a href="{{ route('admin.blog.create') }}" class="rounded-full bg-[#141413] px-5 py-2.5 text-xs font-semibold tracking-wider text-white uppercase">New post</a>
</div>
<div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Title</th>
                <th class="px-5 py-3 font-semibold">Status</th>
                <th class="px-5 py-3 font-semibold">Published</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($posts as $post)
                <tr>
                    <td class="px-5 py-4">
                        <p class="font-semibold">{{ $post->title }}</p>
                        <p class="text-xs text-stone-500">/blog/{{ $post->slug }}</p>
                    </td>
                    <td class="px-5 py-4 text-xs">
                        @if ($post->is_published && $post->published_at?->lte(now()))
                            <span class="rounded-full bg-emerald-50 px-2 py-1 font-semibold text-emerald-800">Live</span>
                        @elseif ($post->is_published)
                            <span class="rounded-full bg-amber-50 px-2 py-1 font-semibold text-amber-800">Scheduled</span>
                        @else
                            <span class="text-stone-400">Draft</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-xs text-stone-500">{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
                    <td class="px-5 py-4 text-right">
                        @if ($post->is_published && $post->published_at?->lte(now()))
                            <a href="{{ route('blog.show', $post->slug) }}" class="mr-3 text-xs font-semibold text-stone-500" target="_blank" rel="noopener">View</a>
                        @endif
                        <a href="{{ route('admin.blog.edit', $post) }}" class="font-semibold text-[#B08D57]">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-5 py-10 text-center text-sm text-stone-500">No posts yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $posts->links() }}</div>
@endsection
