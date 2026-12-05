@extends('layouts.admin')

@section('title', $post->exists ? 'Edit post' : 'New post')
@section('heading', $post->exists ? 'Edit post' : 'New post')

@section('content')
<form id="blog-form" method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}" class="max-w-4xl space-y-4 rounded-3xl border border-stone-200/80 bg-white p-6">
    @csrf
    @if ($post->exists) @method('PUT') @endif

    <label class="block text-sm">Title
        <input name="title" id="post-title" value="{{ old('title', $post->title) }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>

    <label class="block text-sm">Slug
        <input name="slug" id="post-slug" value="{{ old('slug', $post->slug) }}" maxlength="255" placeholder="auto from title if empty" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>

    <label class="block text-sm">Excerpt
        <textarea name="excerpt" rows="2" maxlength="320" placeholder="One or two sentences for listing cards and search results" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">{{ old('excerpt', $post->excerpt) }}</textarea>
    </label>

    <label class="block text-sm">Body
        <textarea name="body" id="post-body" rows="16" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">{{ old('body', $post->body) }}</textarea>
        <span class="mt-1 block text-xs text-stone-500">Use the toolbar, or open <strong>Code</strong> to paste HTML. Scripts are stripped on save; tables, embeds, and headings are kept.</span>
    </label>

    <div class="space-y-3">
        <span class="block text-sm font-medium">Cover image</span>
        <label class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-700 bg-[#141413] px-6 py-8 text-center transition hover:border-[#B08D57]">
            <span class="text-sm font-semibold text-stone-100">Upload cover (JPG, PNG, WEBP up to 5MB)</span>
            <input type="file" name="cover_file" id="cover-input" accept="image/*" class="sr-only">
        </label>
        <label class="block text-sm">Cover alt text
            <input name="cover_alt" value="{{ old('cover_alt', $post->cover_alt) }}" maxlength="160" placeholder="Describe the photo for search and accessibility" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <div id="cover-preview" class="{{ $post->cover_image ? '' : 'hidden' }} flex items-center gap-4 rounded-2xl border border-stone-700 bg-[#141413] p-3">
            <img id="cover-preview-img" src="{{ $post->cover_image }}" alt="" class="h-20 w-36 rounded-xl object-cover">
            <p class="text-xs text-stone-300">Used for Open Graph, Twitter, and listing cards.</p>
        </div>
    </div>

    <div class="rounded-2xl border border-stone-200 bg-[#FAF9F6] p-4 space-y-3">
        <p class="text-xs font-semibold tracking-wider text-stone-500 uppercase">SEO</p>
        <label class="block text-sm">Meta title
            <input name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" maxlength="70" placeholder="Defaults to the post title" class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5">
        </label>
        <label class="block text-sm">Meta description
            <textarea name="meta_description" rows="2" maxlength="160" placeholder="Defaults to the excerpt" class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5">{{ old('meta_description', $post->meta_description) }}</textarea>
        </label>
        <label class="block text-sm">Canonical URL (optional)
            <input name="canonical_url" value="{{ old('canonical_url', $post->canonical_url) }}" placeholder="Leave blank to use /blog/{slug}" class="mt-1.5 w-full rounded-xl border border-stone-200 bg-white px-3 py-2.5">
        </label>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-sm">Author name
            <input name="author_name" value="{{ old('author_name', $post->author_name) }}" maxlength="120" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm">Publish at
            <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\\TH:i')) }}" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
    </div>

    <label class="flex items-center gap-2 text-sm font-semibold">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" name="is_published" value="1" @checked(filter_var(old('is_published', $post->is_published), FILTER_VALIDATE_BOOLEAN))> Published
    </label>

    <div class="flex items-center justify-between">
        <button type="submit" class="rounded-full bg-[#141413] px-6 py-3 text-xs font-semibold tracking-wider text-white uppercase">Save post</button>
        @if ($post->exists)
            <button type="submit" form="delete-post" class="text-sm font-semibold text-rose-600" onclick="return confirm('Delete this blog post?')">Delete</button>
        @endif
    </div>
</form>
@if ($post->exists)
    <form id="delete-post" method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="hidden">@csrf @method('DELETE')</form>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@7.6.0/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    const uploadUrl = @json(route('admin.blog.upload'));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    tinymce.init({
        selector: '#post-body',
        skin: 'oxide-dark',
        content_css: 'dark',
        plugins: 'lists link image table code autoresize wordcount',
        toolbar: 'undo redo | blocks | bold italic | bullist numlist | link image table | blockquote | code | removeformat',
        menubar: false,
        branding: false,
        convert_urls: false,
        relative_urls: false,
        valid_elements: '*[*]',
        extended_valid_elements: 'iframe[src|width|height|allow|allowfullscreen|title|class],video[src|controls|width|height|poster|class],source[src|type]',
        automatic_uploads: true,
        images_upload_handler: (blobInfo) => new Promise((resolve, reject) => {
            const formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            fetch(uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                body: formData,
            }).then(async (response) => {
                const payload = await response.json().catch(() => ({}));
                if (! response.ok || ! payload.location) {
                    reject(payload.message || 'Image upload failed.');
                    return;
                }
                resolve(payload.location);
            }).catch(() => reject('Image upload failed.'));
        }),
        setup: (editor) => {
            editor.on('change input undo redo', () => editor.save());
        },
    });
    document.getElementById('blog-form')?.addEventListener('submit', () => tinymce.triggerSave());

    document.getElementById('cover-input')?.addEventListener('change', (event) => {
        const file = event.target.files?.[0];
        if (! file) return;
        const preview = document.getElementById('cover-preview');
        const img = document.getElementById('cover-preview-img');
        img.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    });
</script>
@endpush
