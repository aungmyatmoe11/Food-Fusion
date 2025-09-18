<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Inertia\Inertia;
use Inertia\Response;

class CommunityController extends Controller
{
    /**
     * Display the community cookbook page.
     */
    public function index(): Response
    {
        $communityRecipes = Recipe::published()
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

        return Inertia::render('CommunityPage', [
            'communityRecipes' => $communityRecipes,
        ]);
    }
}
