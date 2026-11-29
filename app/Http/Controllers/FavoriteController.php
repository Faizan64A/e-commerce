<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\FavoriteService;
use Illuminate\Http\JsonResponse;

class FavoriteController extends Controller
{
    public function toggle(Product $product, FavoriteService $favorites): JsonResponse
    {
        abort_unless($product->is_active, 404);

        $active = $favorites->toggle($product);

        return response()->json([
            'active' => $active,
            'fav_ids' => $favorites->ids(),
            'fav_count' => $favorites->count(),
            'message' => $active ? 'Added to favorites' : 'Removed from favorites',
        ]);
    }
}
