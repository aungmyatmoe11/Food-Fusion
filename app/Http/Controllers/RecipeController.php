<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Inertia\Inertia;
use Inertia\Response;

class RecipeController extends Controller
{
    /**
     * Display the recipe collection page.
     */
    public function index(): Response
    {
        $recipes = Recipe::published()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->through(function ($recipe) {
                return [
                    'id' => $recipe->id,
                    'title' => $recipe->title,
                    'description' => $recipe->description,
                    'time' => $recipe->time,
                    'difficulty' => $recipe->difficulty,
                    'rating' => $recipe->rating,
                    'reviews_count' => $recipe->reviews_count,
                    'image' => $recipe->image,
                    'category' => $recipe->category,
                    'user' => $recipe->user ? [
                        'first_name' => $recipe->user->first_name,
                        'last_name' => $recipe->user->last_name,
                    ] : null,
                ];
            });

        return Inertia::render('RecipeCollection', [
            'recipes' => $recipes,
        ]);
    }

    /**
     * Display the specified recipe.
     */
    public function show(Recipe $recipe): Response
    {
        // Increment view count
        $recipe->increment('views_count');

        $recipeData = [
            'id' => $recipe->id,
            'title' => $recipe->title,
            'description' => $recipe->description,
            'time' => $recipe->time,
            'difficulty' => $recipe->difficulty,
            'rating' => $recipe->rating,
            'reviews_count' => $recipe->reviews_count,
            'image' => $recipe->image,
            'category' => $recipe->category,
            'ingredients' => $recipe->ingredients,
            'instructions' => $recipe->instructions,
            'nutrition_info' => $recipe->nutrition_info,
            'tags' => $recipe->tags,
            'servings' => $recipe->servings,
            'prep_time' => $recipe->prep_time,
            'cook_time' => $recipe->cook_time,
            'total_time' => $recipe->total_time,
            'calories_per_serving' => $recipe->calories_per_serving,
            'is_vegetarian' => $recipe->is_vegetarian,
            'is_vegan' => $recipe->is_vegan,
            'is_gluten_free' => $recipe->is_gluten_free,
            'is_dairy_free' => $recipe->is_dairy_free,
            'is_nut_free' => $recipe->is_nut_free,
            'views_count' => $recipe->views_count,
            'likes_count' => $recipe->likes_count,
            'saves_count' => $recipe->saves_count,
            'user' => $recipe->user ? [
                'first_name' => $recipe->user->first_name,
                'last_name' => $recipe->user->last_name,
            ] : null,
        ];

        return Inertia::render('RecipeDetail', [
            'recipe' => $recipeData,
        ]);
    }
}
