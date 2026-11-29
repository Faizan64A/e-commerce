<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'sku', 'size', 'color', 'price', 'compare_price', 'stock', 'is_active'])]
class ProductVariant extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function unitPrice(): int
    {
        return (int) ($this->price ?? $this->product->price);
    }

    public function comparePrice(): int
    {
        $compare = $this->compare_price ?? $this->product->compare_price ?? $this->unitPrice();

        return (int) $compare;
    }
}
