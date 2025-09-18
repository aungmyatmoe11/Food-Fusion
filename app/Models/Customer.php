<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Customer extends BaseModel
{
    protected $fillable = [
        'name',
        'social_media_name',
        'address',
        'phone',
        'contact_numbers',
        'status',
        'notes',
    ];

    protected $casts = [
        'contact_numbers' => 'array',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeFilter(Builder $query, array $filters = []): Builder
    {
        $query->when(data_get($filters, 'search_text'), function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('social_media_name', 'like', '%' . $search . '%');
            });
        });

        $query->when(data_get($filters, 'status'), fn($query, $status) => $query->where('status', $status));

        return $query;
    }

    /**
     * Find customer by phone number
     */
    public static function findByPhone(string $phone): ?self
    {
        return static::where('phone', $phone)->first();
    }

    /**
     * Create or find customer by phone
     */
    public static function findOrCreateByPhone(string $phone, array $data = []): self
    {
        $customer = static::findByPhone($phone);

        if (!$customer) {
            $customer = static::create(array_merge([
                'phone' => $phone,
                'name' => $data['name'] ?? 'Customer',
            ], $data));
        }

        return $customer;
    }
}
