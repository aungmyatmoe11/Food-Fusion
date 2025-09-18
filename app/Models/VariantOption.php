<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class VariantOption extends BaseModel
{
    protected $fillable = [
        'variant_type_id',
        'name',
        'value',
    ];

    protected $casts = [
        // Removed is_active and sort_order
    ];

    // Relationships
    public function variantType()
    {
        return $this->belongsTo(VariantType::class);
    }

    public function productVariants()
    {
        return $this->belongsToMany(ProductVariant::class, 'product_variant_options')
            ->using(ProductVariantOption::class)
            ->withPivot('id');
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('name');
    }

    public function scopeForVariantType(Builder $query, $variantTypeId): Builder
    {
        return $query->where('variant_type_id', $variantTypeId);
    }

    // Helper methods
    public function getFullNameAttribute(): string
    {
        return "{$this->variantType->name}: {$this->name}";
    }
}