<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\BlogHtml;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $posts = Post::query()
            ->published()
            ->paginate(10)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('blog.partials.cards', ['posts' => $posts])->render(),
                'next' => $posts->hasMorePages() ? $posts->nextPageUrl() : null,
            ]);
        }

        return view('blog.index', [
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()->published()->where('slug', $slug)->firstOrFail();

        $related = Post::query()
            ->published()
            ->whereKeyNot($post->id)
            ->limit(5)
            ->get();

        $body = BlogHtml::sanitize($post->body);

        return view('blog.show', [
            'post' => $post,
            'body' => $body,
            'outline' => BlogHtml::outline($body),
            'related' => $related,
        ]);
    }
}
