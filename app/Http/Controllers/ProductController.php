<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Subcategory;
use App\Support\Storefront;
use App\Support\StorefrontCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $key = StorefrontCache::listingKey('home', 1, 'categorized-v4');

        $payload = Cache::remember($key, now()->addMinutes(30), function (): array {
            $categories = Category::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $departmentCategories = Category::query()
                ->where('is_active', true)
                ->where('show_on_home', true)
                ->orderBy('home_sort_order')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit(Category::HOME_LIMIT)
                ->get(['id', 'name', 'slug', 'image', 'tagline'])
                ->map(fn (Category $category): array => [
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'image' => $category->image,
                    'tagline' => $category->tagline,
                ])
                ->all();

            $categorySections = [];
            foreach ($categories as $category) {
                $products = Product::query()
                    ->storefront()
                    ->where('category_id', $category->id)
                    ->orderByDesc('id')
                    ->limit(8)
                    ->get();

                if ($products->isEmpty()) {
                    continue;
                }

                $categorySections[] = [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'products' => Storefront::cards($products),
                ];
            }

            $banners = Banner::query()->active()->get();

            $serializeBanner = static fn (Banner $banner): array => [
                'id' => $banner->id,
                'title' => $banner->title,
                'badge' => $banner->badge,
                'description' => $banner->description,
                'image' => $banner->image,
                'button_text' => $banner->button_text,
                'button_link' => $banner->button_link,
                'placement' => $banner->placement,
                'category_id' => $banner->category_id,
            ];

            $bannersAfterDepartments = $banners
                ->where('placement', Banner::PLACEMENT_AFTER_DEPARTMENTS)
                ->map($serializeBanner)
                ->values()
                ->all();

            $bannersAfterCategory = $banners
                ->where('placement', Banner::PLACEMENT_AFTER_CATEGORY)
                ->groupBy('category_id')
                ->map(fn ($group) => $group->map($serializeBanner)->values()->all())
                ->all();

            $bannersBottom = $banners
                ->where('placement', Banner::PLACEMENT_BOTTOM)
                ->map($serializeBanner)
                ->values()
                ->all();

            return [
                'departmentCategories' => $departmentCategories,
                'activeCategoryCount' => $categories->count(),
                'categorySections' => $categorySections,
                'bannersAfterDepartments' => $bannersAfterDepartments,
                'bannersAfterCategory' => $bannersAfterCategory,
                'bannersBottom' => $bannersBottom,
            ];
        });

        return view('products.index', $payload);
    }

    public function show(string $slug): View
    {
        $key = StorefrontCache::detailKey($slug);

        $payload = Cache::remember($key, now()->addMinutes(30), function () use ($slug): array {
            $product = Product::query()
                ->storefront()
                ->with(['reviews.user', 'supplier'])
                ->where('slug', $slug)
                ->firstOrFail();

            $related = Product::query()
                ->storefront()
                ->where('id', '!=', $product->id)
                ->where(function ($query) use ($product): void {
                    $query->where('subcategory_id', $product->subcategory_id)
                        ->orWhere('category_id', $product->category_id);
                })
                ->limit(3)
                ->get();

            return [
                'product' => Storefront::detail($product),
                'relatedProducts' => Storefront::cards($related),
            ];
        });

        $canReview = auth()->check() && OrderItem::query()
            ->where('product_id', $payload['product']['id'])
            ->whereHas('order', fn ($query) => $query
                ->where('user_id', auth()->id())
                ->where('status', 'delivered'))
            ->exists();

        return view('products.show', [
            ...$payload,
            'canReview' => $canReview,
        ]);
    }

    public function search(Request $request): View|JsonResponse
    {
        $query = trim($request->string('q')->toString());
        $pageNumber = max(1, $request->integer('page', 1));
        $key = StorefrontCache::listingKey('search', $pageNumber, mb_strtolower($query));

        $cached = Cache::remember($key, now()->addMinutes(15), function () use ($query, $request): array {
            $products = Product::query()->storefront()->orderByDesc('id');

            if ($query !== '') {
                $products->where(function ($builder) use ($query): void {
                    $builder->where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->orWhereHas('category', fn ($category) => $category->where('name', 'like', "%{$query}%"))
                        ->orWhereHas('subcategory', fn ($subcategory) => $subcategory->where('name', 'like', "%{$query}%"));
                });
            }

            return $this->serializePage($products->paginate(24)->withQueryString(), $request);
        });

        return $this->respondWithCachedListing($request, $cached, 'products.search', ['query' => $query]);
    }

    public function category(Request $request, string $slug): View|JsonResponse
    {
        $pageNumber = max(1, $request->integer('page', 1));

        if ($slug === 'new-arrivals') {
            $key = StorefrontCache::listingKey('category', $pageNumber, 'new-arrivals');
            $cached = Cache::remember($key, now()->addMinutes(30), function () use ($request): array {
                return $this->serializePage(
                    Product::query()->storefront()->where('is_new', true)->orderByDesc('id')->paginate(24),
                    $request,
                );
            });

            return $this->respondWithCachedListing($request, $cached, 'products.category', [
                'slug' => $slug,
                'name' => 'New Arrivals',
                'subcategories' => [],
                'activeSub' => null,
            ]);
        }

        $requestedSub = $request->string('sub')->toString();
        $key = StorefrontCache::listingKey('category', $pageNumber, $slug.'|'.$requestedSub);

        $cached = Cache::remember($key, now()->addMinutes(30), function () use ($slug, $requestedSub, $request): ?array {
            $category = Category::query()->where('slug', $slug)->where('is_active', true)->first();

            if ($category) {
                $subcategories = $category->subcategories()->where('is_active', true)->get();
                $active = $subcategories->firstWhere('slug', $requestedSub);
                $products = Product::query()->storefront()->where('category_id', $category->id)->orderByDesc('id');

                if ($active) {
                    $products->where('subcategory_id', $active->id);
                }

                return [
                    'page' => $this->serializePage($products->paginate(24)->withQueryString(), $request),
                    'extra' => [
                        'slug' => $slug,
                        'name' => $category->name,
                        'subcategories' => $subcategories->map(fn (Subcategory $sub): array => [
                            'slug' => $sub->slug,
                            'name' => $sub->name,
                            'image' => $sub->image,
                        ])->all(),
                        'activeSub' => $active?->slug,
                    ],
                ];
            }

            $subcategory = Subcategory::query()->where('slug', $slug)->where('is_active', true)->first();
            if ($subcategory === null) {
                return null;
            }

            return [
                'page' => $this->serializePage(
                    Product::query()->storefront()->where('subcategory_id', $subcategory->id)->orderByDesc('id')->paginate(24),
                    $request,
                ),
                'extra' => [
                    'slug' => $slug,
                    'name' => $subcategory->name,
                    'subcategories' => [],
                    'activeSub' => null,
                ],
            ];
        });

        abort_if($cached === null, 404);

        return $this->respondWithCachedListing($request, $cached['page'], 'products.category', $cached['extra']);
    }

    /**
     * @return array{cards: list<array<string, mixed>>, total: int, perPage: int, currentPage: int, path: string, query: array<string, mixed>}
     */
    private function serializePage(LengthAwarePaginator $page, Request $request): array
    {
        return [
            'cards' => Storefront::cards($page->getCollection()),
            'total' => $page->total(),
            'perPage' => $page->perPage(),
            'currentPage' => $page->currentPage(),
            'path' => $page->path(),
            'query' => $request->query(),
        ];
    }

    /**
     * @param  array{cards: list<array<string, mixed>>, total: int, perPage: int, currentPage: int, path: string, query: array<string, mixed>}  $cached
     * @param  array<string, mixed>  $data
     */
    private function respondWithCachedListing(Request $request, array $cached, string $view, array $data = []): View|JsonResponse
    {
        $page = new LengthAwarePaginator(
            $cached['cards'],
            $cached['total'],
            $cached['perPage'],
            $cached['currentPage'],
            [
                'path' => $cached['path'],
                'query' => $cached['query'],
            ],
        );

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('partials.product-cards', ['products' => $cached['cards']])->render(),
                'next' => $page->nextPageUrl(),
            ]);
        }

        return view($view, [
            ...$data,
            'products' => $cached['cards'],
            'productPage' => $page,
        ]);
    }
}
