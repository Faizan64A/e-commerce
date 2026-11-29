<?php

namespace App\Services;

use App\Models\Favorite;
use App\Models\Product;
use App\Models\User;
use App\Support\Storefront;
use Illuminate\Database\Eloquent\Builder;

class FavoriteService
{
    /**
     * @return list<int>
     */
    public function ids(): array
    {
        return $this->query()
            ->pluck('product_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }

    public function count(): int
    {
        return $this->query()->count();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function cards(): array
    {
        $ids = $this->ids();

        if ($ids === []) {
            return [];
        }

        $products = Product::query()
            ->storefront()
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn (Product $product): int => array_search($product->id, $ids, true))
            ->values();

        return Storefront::cards($products);
    }

    public function toggle(Product $product): bool
    {
        $existing = $this->query()->where('product_id', $product->id)->first();

        if ($existing) {
            $existing->delete();

            return false;
        }

        Favorite::query()->create([
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : session()->getId(),
            'product_id' => $product->id,
        ]);

        return true;
    }

    public function adoptGuest(string $sessionId, User $user): void
    {
        $guestRows = Favorite::query()
            ->where('session_id', $sessionId)
            ->whereNull('user_id')
            ->get();

        foreach ($guestRows as $row) {
            $owned = Favorite::query()
                ->where('user_id', $user->id)
                ->where('product_id', $row->product_id)
                ->exists();

            if ($owned) {
                $row->delete();

                continue;
            }

            $row->update([
                'user_id' => $user->id,
                'session_id' => null,
            ]);
        }
    }

    /**
     * @return Builder<Favorite>
     */
    private function query(): Builder
    {
        if ($user = auth()->user()) {
            return Favorite::query()->where('user_id', $user->id);
        }

        return Favorite::query()
            ->where('session_id', session()->getId())
            ->whereNull('user_id');
    }
}
