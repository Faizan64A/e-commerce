@extends('layouts.admin')

@section('title', 'Messages')
@section('heading', 'Messages')

@section('content')
<div class="space-y-3">
    @forelse ($messages as $message)
        <article class="rounded-3xl border border-stone-200/80 bg-white p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-semibold">{{ $message->name }}</p>
                    <p class="text-xs text-stone-500">{{ $message->email }} · {{ $message->created_at->format('d M Y, H:i') }}</p>
                </div>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-sm font-semibold text-rose-600">Delete</button>
                </form>
            </div>
            <p class="mt-3 text-sm leading-relaxed text-stone-700">{{ $message->message }}</p>
        </article>
    @empty
        <p class="rounded-3xl border border-stone-200 bg-white p-8 text-sm text-stone-500">No contact messages yet.</p>
    @endforelse
</div>
<div class="mt-5">{{ $messages->links() }}</div>
@endsection
