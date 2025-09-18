<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Order extends BaseModel
{
    protected $fillable = [
        'order_number',
        'status',
        'subtotal',
        'discount_amount',
        'total_amount',
        'notes',
        'remark',
        'customer_id',
        'delivery_mode',
        'delivery_fee',
        'payment_mode',
        'payment_status',
        'delivery_address',
        'special_instructions',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'discount_amount' => 'float',
        'total_amount' => 'float',
        'delivery_fee' => 'float',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function scopeFilter(Builder $query, array $filters = []): Builder
    {
        $query->when(data_get($filters, 'search_text'), function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('order_number', 'like', '%' . $search . '%')
                    ->orWhere('notes', 'like', '%' . $search . '%');
            });
        });

        $query->when(data_get($filters, 'status'), fn($query, $status) => $query->where('status', $status));
        $query->when(data_get($filters, 'start_date'), fn($query, $start_date) => $query->whereDate('created_at', '>=', $start_date));
        $query->when(data_get($filters, 'end_date'), fn($query, $end_date) => $query->whereDate('created_at', '<=', $end_date));

        return $query;
    }

    /**
     * Generate unique order number
     */
    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . date('Ymd') . '-';
        $lastOrder = static::where('order_number', 'like', $prefix . '%')
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}