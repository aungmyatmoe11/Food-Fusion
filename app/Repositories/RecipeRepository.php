<?php

namespace App\Repositories;

use App\Models\Recipe;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class RecipeRepository extends BaseRepository
{
    public function __construct(Recipe $model)
    {
        parent::__construct($model);
    }

    /**
     * Get featured recipes with user relationship
     */
    public function getFeatured(int $limit = 3): Collection
    {
        return $this->model
            ->with('user')
            ->where('is_featured', true)
            ->where('is_published', true)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get published recipes with pagination
     */
    public function getPublished(int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->with('user')
            ->where('is_published', true)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get recipes by category
     */
    public function getByCategory(string $category, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->with('user')
            ->where('category', $category)
            ->where('is_published', true)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get recipes by difficulty level
     */
    public function getByDifficulty(string $difficulty, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->with('user')
            ->where('difficulty', $difficulty)
            ->where('is_published', true)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Search recipes by title or description
     */
    public function search(string $query, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->with('user')
            ->where('is_published', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('category', 'like', "%{$query}%");
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get recipes by dietary restrictions
     */
    public function getByDietaryRestrictions(array $restrictions, int $perPage = 12): LengthAwarePaginator
    {
        $query = $this->model->with('user')->where('is_published', true);

        foreach ($restrictions as $restriction) {
            $query->where($restriction, true);
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Get top rated recipes
     */
    public function getTopRated(int $limit = 10): Collection
    {
        return $this->model
            ->with('user')
            ->where('is_published', true)
            ->orderBy('rating', 'desc')
            ->orderBy('reviews_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get most viewed recipes
     */
    public function getMostViewed(int $limit = 10): Collection
    {
        return $this->model
            ->with('user')
            ->where('is_published', true)
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Increment view count for a recipe
     */
    public function incrementViews(string $id): bool
    {
        $recipe = $this->findOrFail($id);
        return $recipe->increment('views_count');
    }

    /**
     * Get recipe statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_recipes' => $this->model->where('is_published', true)->count(),
            'featured_recipes' => $this->model->where('is_featured', true)->count(),
            'total_views' => $this->model->sum('views_count'),
            'total_likes' => $this->model->sum('likes_count'),
            'total_saves' => $this->model->sum('saves_count'),
            'average_rating' => $this->model->avg('rating'),
        ];
    }
}
