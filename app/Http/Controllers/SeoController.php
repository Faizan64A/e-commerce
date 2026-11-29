<?php

namespace App\Http\Controllers;

use App\Models\Category;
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

        $xml = view('seo.sitemap', [
            'categories' => $categories,
            'products' => $products,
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
            '- [Home](' . route('products.index') . '): Browse the full collection.',
            '- [New Arrivals](' . route('products.category', 'new-arrivals') . '): Latest arrivals in the store.',
            '- [Search](' . route('products.search') . '): Search products by name, category, or description.',
            '- [Sitemap](' . route('seo.sitemap') . '): Full XML sitemap of all categories and products.',
            '',
            '## Categories',
        ];

        foreach ($categories as $category) {
            $lines[] = '- [' . $category->name . '](' . route('products.category', $category->slug) . ')';
        }

        $lines[] = '';
        $lines[] = '## Products';

        foreach ($products as $product) {
            $summary = str($product->description ?? '')->squish()->limit(120)->toString();
            $lines[] = '- [' . $product->name . '](' . route('products.show', $product->slug) . ')'
                . ($summary !== '' ? ': ' . $summary : '');
        }

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
}
