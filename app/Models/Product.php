<?php

namespace App\Models;

use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Builder;


class Product extends BaseModel
{

    protected $fillable = [
        'name',
        'sku',
        'slug',
        'status',
        'is_active',
        'is_new',
        'is_have_variants',
        'description',
        'original_price',
        'sale_price',
        'stock',
        'category_id',
        'remark',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_new' => 'boolean',
        'is_have_variants' => 'boolean',
        'sale_price' => 'float',
        'original_price' => 'float',
        'stock' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function uploads()
    {
        return $this->morphMany(Upload::class, 'uploadable');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants()
    {
        return $this->hasMany(ProductVariant::class)->active();
    }

    // Check if product has variants
    public function hasVariants(): bool
    {
        return $this->variants()->count() > 0;
    }

    // Get total stock from all variants
    public function getTotalVariantStockAttribute(): int
    {
        return $this->variants()->sum('stock');
    }

    // Get minimum price from variants
    public function getMinVariantPriceAttribute(): ?float
    {
        $minPrice = $this->variants()->whereNotNull('sale_price')->min('sale_price');
        return $minPrice ?? $this->sale_price;
    }

    // Get maximum price from variants
    public function getMaxVariantPriceAttribute(): ?float
    {
        $maxPrice = $this->variants()->whereNotNull('sale_price')->max('sale_price');
        return $maxPrice ?? $this->sale_price;
    }

    public function scopeFilter(Builder $query, array $filters = []): Builder
    {
        $query->when(data_get($filters, 'search_text'), function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%')
                    ->orWhereHas('variants', function ($variantQuery) use ($search) {
                        $variantQuery->where('sku', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        });

        $query->when(data_get($filters, 'status'), fn($query, $status) => $query->where('status', $status));

        $query->when(data_get($filters, 'category_id'), fn($query, $category_id) => $query->whereIn('category_id', Category::getSelfAndAllDescendantIds($category_id)));
        $query->when(data_get($filters, 'start_date'), fn($query, $start_date) => $query->whereDate('created_at', '>=', $start_date));
        $query->when(data_get($filters, 'end_date'), fn($query, $end_date) => $query->whereDate('created_at', '<=', $end_date));
        $query->when(data_get($filters, 'product_type'), fn($query, $product_type) => $query->where('is_have_variants', $product_type === ProductType::VARIANT()));

        return $query;
    }
}