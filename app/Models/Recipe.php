<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'time',
        'difficulty',
        'rating',
        'reviews_count',
        'image',
        'category',
        'ingredients',
        'instructions',
        'user_id',
        'is_featured',
        'is_published',
        'nutrition_info',
        'tags',
        'servings',
        'prep_time',
        'cook_time',
        'total_time',
        'calories_per_serving',
        'is_vegetarian',
        'is_vegan',
        'is_gluten_free',
        'is_dairy_free',
        'is_nut_free',
        'views_count',
        'likes_count',
        'saves_count'
    ];

    protected $casts = [
        'ingredients' => 'array',
        'instructions' => 'array',
        'nutrition_info' => 'array',
        'tags' => 'array',
        'rating' => 'decimal:1',
        'calories_per_serving' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'is_vegetarian' => 'boolean',
        'is_vegan' => 'boolean',
        'is_gluten_free' => 'boolean',
        'is_dairy_free' => 'boolean',
        'is_nut_free' => 'boolean',
    ];

    /**
     * Get the user that owns the recipe.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for featured recipes
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for published recipes
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
