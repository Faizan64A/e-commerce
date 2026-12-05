<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\BlogHtml;
use App\Support\MediaDisk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('admin.blog.index', [
            'posts' => Post::query()->orderByDesc('published_at')->orderByDesc('id')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.form', [
            'post' => new Post([
                'is_published' => false,
                'author_name' => 'Revecart Editorial',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Post::query()->create($this->validated($request));

        return redirect()->route('admin.blog.index')->with('status', 'Blog post saved.');
    }

    public function edit(Post $post): View
    {
        return view('admin.blog.form', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.blog.index')->with('status', 'Blog post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.blog.index')->with('status', 'Blog post removed.');
    }

    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'max:5120', 'mimes:jpeg,jpg,png,webp,gif'],
        ]);

        $url = MediaDisk::store($request->file('file'), 'blog');

        return response()->json(['location' => $url]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('posts', 'slug')->whereNull('deleted_at')->ignore($post?->id)],
            'excerpt' => ['nullable', 'string', 'max:320'],
            'body' => ['required', 'string'],
            'cover_file' => ['nullable', 'image', 'max:5120', 'mimes:jpeg,jpg,png,webp,gif'],
            'cover_alt' => ['nullable', 'string', 'max:160'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'canonical_url' => ['nullable', 'url', 'max:2048'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'published_at' => ['nullable', 'date'],
        ]);

        $data['body'] = BlogHtml::sanitize($data['body']);
        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['excerpt'] = filled($data['excerpt'] ?? null)
            ? str($data['excerpt'])->squish()->limit(320)->toString()
            : BlogHtml::excerptFrom($data['body'], 180);
        $data['meta_title'] = filled($data['meta_title'] ?? null)
            ? $data['meta_title']
            : str($data['title'])->limit(60)->toString();
        $data['meta_description'] = filled($data['meta_description'] ?? null)
            ? $data['meta_description']
            : str($data['excerpt'])->limit(155)->toString();
        $data['author_name'] = filled($data['author_name'] ?? null) ? $data['author_name'] : 'Revecart Editorial';
        $data['cover_alt'] = filled($data['cover_alt'] ?? null) ? $data['cover_alt'] : $data['title'];
        $data['reading_time_minutes'] = BlogHtml::readingMinutes($data['body']);
        $data['is_published'] = $request->boolean('is_published');
        $data['canonical_url'] = filled($data['canonical_url'] ?? null) ? $data['canonical_url'] : null;

        if ($request->hasFile('cover_file')) {
            $data['cover_image'] = MediaDisk::store($request->file('cover_file'), 'blog');
        } elseif ($post) {
            $data['cover_image'] = $post->cover_image;
        }

        unset($data['cover_file']);

        if ($data['is_published']) {
            $data['published_at'] = filled($data['published_at'] ?? null)
                ? $data['published_at']
                : ($post?->published_at ?? now());
        } else {
            $data['published_at'] = filled($data['published_at'] ?? null) ? $data['published_at'] : null;
        }

        return $data;
    }
}
