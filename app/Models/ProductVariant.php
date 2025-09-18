<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class ProductVariant extends BaseModel
{
    protected $fillable = [
        'product_id',
        'sku',
        'name',
        'status',
        'original_price',
        'sale_price',
        'stock',
        'description',
    ];

    protected $casts = [
        'original_price' => 'float',
        'sale_price' => 'float',
        'stock' => 'integer',
    ];

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($model) {
    //         if (empty($model->sku)) {
    //             $model->sku = static::generateSku($model->product);
    //         }
    //     });
    // }

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variantOptions()
    {
        return $this->belongsToMany(VariantOption::class, 'product_variant_options')
            ->using(ProductVariantOption::class)
            ->withPivot('id');
    }

    public function uploads()
    {
        return $this->morphMany(Upload::class, 'uploadable');
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeByProduct(Builder $query, $productId): Builder
    {
        return $query->where('product_id', $productId);
    }

    // Helper methods
    public function getFinalSalePriceAttribute(): float
    {
        return $this->sale_price ?? $this->product->sale_price;
    }

    public function getFinalOriginalPriceAttribute(): float
    {
        return $this->original_price ?? $this->product->original_price;
    }

    public function getVariantNameAttribute(): string
    {
        if (!empty($this->name)) {
            return $this->name;
        }

        $optionNames = $this->variantOptions()
            ->with('variantType')
            ->get()
            ->map(function ($option) {
                return $option->name;
            })
            ->implode(' / ');

        return $this->product->name . ' - ' . $optionNames ?: 'Default Variant';
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->product->name} - {$this->variant_name}";
    }

    public function isLowStock(): bool
    {
        return $this->stock <= 5; // Default low stock threshold
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    // SKU generation
    public static function generateSku(?Product $product = null): string
    {
        $prefix = $product ? strtoupper(substr($product->sku, 0, 3)) : 'VAR';
        $timestamp = now()->format('ymdHis');
        $random = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);

        return "{$prefix}-{$timestamp}-{$random}";
    }

    // Auto-generate variant name from options
    public function updateVariantName(): void
    {
        $optionNames = $this->variantOptions()
            ->with('variantType')
            ->get()
            ->sortBy('variantType.sort_order')
            ->map(function ($option) {
                return $option->name;
            })
            ->implode(' / ');

        $this->update(['name' => $optionNames]);
    }
}