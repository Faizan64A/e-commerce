@extends('layouts.admin')

@section('title', 'Reviews')
@section('heading', 'Reviews')

@section('content')
<div class="space-y-3">
    @forelse ($reviews as $review)
        <article class="flex items-start justify-between gap-4 rounded-3xl border border-stone-200/80 bg-white p-5">
            <div>
                <p class="text-sm font-semibold">{{ $review->product?->name }} · {{ $review->rating }}/5</p>
                <p class="text-xs text-stone-500">{{ $review->user?->name }} · {{ $review->created_at->diffForHumans() }}</p>
                <p class="mt-2 text-sm text-stone-700">{{ $review->comment }}</p>
            </div>
            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Remove this review?')">
                @csrf
                @method('DELETE')
                <button class="text-sm font-semibold text-rose-600">Delete</button>
            </form>
        </article>
    @empty
        <p class="rounded-3xl border border-stone-200 bg-white p-8 text-sm text-stone-500">No reviews yet.</p>
    @endforelse
</div>
<div class="mt-5">{{ $reviews->links() }}</div>
@endsection
