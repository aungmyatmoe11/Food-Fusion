<?php

namespace App\Services;

use App\Repositories\RecipeRepository;
use App\Http\Resources\RecipeResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

class RecipeService
{
    public function __construct(
        private RecipeRepository $recipeRepository
    ) {}

    /**
     * Get featured recipes for homepage
     */
    public function getFeaturedRecipes(int $limit = 3): AnonymousResourceCollection
    {
        $recipes = $this->recipeRepository->getFeatured($limit);
        return RecipeResource::collection($recipes);
    }

    /**
     * Get all published recipes with pagination
     */
    public function getPublishedRecipes(int $perPage = 12): AnonymousResourceCollection
    {
        $recipes = $this->recipeRepository->getPublished($perPage);
        return RecipeResource::collection($recipes);
    }

    /**
     * Get recipe by ID
     */
    public function getRecipeById(string $id): RecipeResource
    {
        $recipe = $this->recipeRepository->findOrFail($id);
        $this->recipeRepository->incrementViews($id);
        return new RecipeResource($recipe);
    }

    /**
     * Search recipes
     */
    public function searchRecipes(string $query, int $perPage = 12): AnonymousResourceCollection
    {
        $recipes = $this->recipeRepository->search($query, $perPage);
        return RecipeResource::collection($recipes);
    }

    /**
     * Get recipes by category
     */
    public function getRecipesByCategory(string $category, int $perPage = 12): AnonymousResourceCollection
    {
        $recipes = $this->recipeRepository->getByCategory($category, $perPage);
        return RecipeResource::collection($recipes);
    }

    /**
     * Get recipes by difficulty
     */
    public function getRecipesByDifficulty(string $difficulty, int $perPage = 12): AnonymousResourceCollection
    {
        $recipes = $this->recipeRepository->getByDifficulty($difficulty, $perPage);
        return RecipeResource::collection($recipes);
    }

    /**
     * Get recipes by dietary restrictions
     */
    public function getRecipesByDietaryRestrictions(array $restrictions, int $perPage = 12): AnonymousResourceCollection
    {
        $recipes = $this->recipeRepository->getByDietaryRestrictions($restrictions, $perPage);
        return RecipeResource::collection($recipes);
    }

    /**
     * Get top rated recipes
     */
    public function getTopRatedRecipes(int $limit = 10): AnonymousResourceCollection
    {
        $recipes = $this->recipeRepository->getTopRated($limit);
        return RecipeResource::collection($recipes);
    }

    /**
     * Get most viewed recipes
     */
    public function getMostViewedRecipes(int $limit = 10): AnonymousResourceCollection
    {
        $recipes = $this->recipeRepository->getMostViewed($limit);
        return RecipeResource::collection($recipes);
    }

    /**
     * Create a new recipe
     */
    public function createRecipe(array $data): RecipeResource
    {
        $recipe = $this->recipeRepository->create($data);
        return new RecipeResource($recipe);
    }

    /**
     * Update a recipe
     */
    public function updateRecipe(string $id, array $data): RecipeResource
    {
        $this->recipeRepository->update($id, $data);
        $recipe = $this->recipeRepository->findOrFail($id);
        return new RecipeResource($recipe);
    }

    /**
     * Delete a recipe
     */
    public function deleteRecipe(string $id): bool
    {
        return $this->recipeRepository->delete($id);
    }

    /**
     * Get recipe statistics
     */
    public function getRecipeStatistics(): array
    {
        return $this->recipeRepository->getStatistics();
    }
}
