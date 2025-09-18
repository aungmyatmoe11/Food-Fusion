<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductVariantOption extends Pivot
{
    use HasUlids;

    protected $table = 'product_variant_options';

    protected $fillable = [
        'product_variant_id',
        'variant_option_id',
    ];

    // Relations
    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function variantOption()
    {
        return $this->belongsTo(VariantOption::class, 'variant_option_id');
    }
}