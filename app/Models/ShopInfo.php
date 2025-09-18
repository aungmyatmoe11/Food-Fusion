<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class ShopInfo extends BaseModel
{
    protected $fillable = [
        'shop_name',
        'address',
        'phone',
        'email',
        'website',
        'description',
        'tax_number',
        'license_number',
    ];

    /**
     * Get the singleton shop info record
     */
    public static function getShopInfo()
    {
        return static::first() ?? static::create([
            'shop_name' => 'My Shop',
            'address' => '',
            'phone' => '',
            'email' => '',
        ]);
    }

    /**
     * Boot method to ensure only one record exists
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (static::count() > 0) {
                throw new \Exception('Only one shop info record is allowed');
            }
        });
    }
}
