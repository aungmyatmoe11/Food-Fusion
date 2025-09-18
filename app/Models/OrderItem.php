<?php

namespace App\Models;

class OrderItem extends BaseModel
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_sku',
        'original_price',
        'discount_price',
        'final_price',
        'quantity',
        'is_gift',
        'line_total',
    ];

    protected $casts = [
        'original_price' => 'float',
        'discount_price' => 'float',
        'final_price' => 'float',
        'quantity' => 'integer',
        'is_gift' => 'boolean',
        'line_total' => 'float',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate final price based on discount or gift status
     */
    public function calculateFinalPrice(): float
    {
        if ($this->is_gift) {
            return 0;
        }

        return $this->discount_price ?? $this->original_price;
    }

    /**
     * Calculate line total
     */
    public function calculateLineTotal(): float
    {
        return $this->calculateFinalPrice() * $this->quantity;
    }
}
