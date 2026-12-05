<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->select(['slug', 'updated_at'])
            ->orderBy('slug')
            ->get();

        $products = Product::query()
            ->storefront()
            ->select(['slug', 'updated_at'])
            ->orderByDesc('id')
            ->get();

        $posts = Post::query()
            ->published()
            ->select(['slug', 'updated_at', 'published_at'])
            ->get();

        $xml = view('seo.sitemap', [
            'categories' => $categories,
            'products' => $products,
            'posts' => $posts,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    public function llms(): Response
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->select(['name', 'slug'])
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->storefront()
            ->select(['name', 'slug', 'description'])
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        $lines = [
            '# Revecart — Luxury Pakistani Pret & Atelier',
            '',
            '> Revecart is an online fashion and apparel store offering Pakistani pret, luxurywear, and curated accessories.',
            '',
            '## Main Pages',
            '- [Home]('.route('products.index').'): Browse the full collection.',
            '- [New Arrivals]('.route('products.category', 'new-arrivals').'): Latest arrivals in the store.',
            '- [Search]('.route('products.search').'): Search products by name, category, or description.',
            '- [Blog]('.route('blog.index').'): Editorial guides on pret, menswear, kidswear, and jewelry.',
            '- [Sitemap]('.route('seo.sitemap').'): Full XML sitemap of all categories, products, and blog posts.',
            '',
            '## Categories',
        ];

        foreach ($categories as $category) {
            $lines[] = '- ['.$category->name.']('.route('products.category', $category->slug).')';
        }

        $posts = Post::query()->published()->select(['title', 'slug', 'excerpt'])->limit(50)->get();
        $lines[] = '';
        $lines[] = '## Blog';
        foreach ($posts as $post) {
            $lines[] = '- ['.$post->title.']('.route('blog.show', $post->slug).')'
                .(filled($post->excerpt) ? ': '.$post->excerpt : '');
        }

        $lines[] = '';
        $lines[] = '## Products';

        foreach ($products as $product) {
            $summary = str($product->description ?? '')->squish()->limit(120)->toString();
            $lines[] = '- ['.$product->name.']('.route('products.show', $product->slug).')'
                .($summary !== '' ? ': '.$summary : '');
        }

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
}
