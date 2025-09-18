<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'time' => $this->time,
            'difficulty' => $this->difficulty,
            'rating' => $this->rating,
            'reviews_count' => $this->reviews_count,
            'image' => $this->image,
            'category' => $this->category,
            'ingredients' => $this->ingredients,
            'instructions' => $this->instructions,
            'nutrition_info' => $this->nutrition_info,
            'tags' => $this->tags,
            'servings' => $this->servings,
            'prep_time' => $this->prep_time,
            'cook_time' => $this->cook_time,
            'total_time' => $this->total_time,
            'calories_per_serving' => $this->calories_per_serving,
            'dietary_info' => [
                'is_vegetarian' => $this->is_vegetarian,
                'is_vegan' => $this->is_vegan,
                'is_gluten_free' => $this->is_gluten_free,
                'is_dairy_free' => $this->is_dairy_free,
                'is_nut_free' => $this->is_nut_free,
            ],
            'engagement' => [
                'views_count' => $this->views_count,
                'likes_count' => $this->likes_count,
                'saves_count' => $this->saves_count,
            ],
            'status' => [
                'is_featured' => $this->is_featured,
                'is_published' => $this->is_published,
            ],
            'author' => $this->when($this->relationLoaded('user'), function () {
                return $this->user ? [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'first_name' => $this->user->first_name,
                    'last_name' => $this->user->last_name,
                ] : null;
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     */
    public function with(Request $request): array
    {
        return [
            'meta' => [
                'version' => '1.0',
                'timestamp' => now()->toISOString(),
            ],
        ];
    }
}
