<?php

namespace App\Repositories;

use App\Models\NewsArticle;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsArticleRepository extends BaseRepository
{
    public function __construct(NewsArticle $model)
    {
        parent::__construct($model);
    }

    /**
     * Get published articles
     */
    public function getPublished(int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->where('is_published', true)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get latest published articles
     */
    public function getLatest(int $limit = 3): Collection
    {
        return $this->model
            ->where('is_published', true)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get articles by category
     */
    public function getByCategory(string $category, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->where('category', $category)
            ->where('is_published', true)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Search articles by title or content
     */
    public function search(string $query, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->where('is_published', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('summary', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('category', 'like', "%{$query}%");
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get articles by read time
     */
    public function getByReadTime(string $readTime, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->where('read_time', $readTime)
            ->where('is_published', true)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get trending articles (most recent with high engagement)
     */
    public function getTrending(int $limit = 5): Collection
    {
        return $this->model
            ->where('is_published', true)
            ->where('created_at', '>=', now()->subDays(7)) // Last 7 days
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get article statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_articles' => $this->model->count(),
            'published_articles' => $this->model->where('is_published', true)->count(),
            'draft_articles' => $this->model->where('is_published', false)->count(),
            'categories_count' => $this->model->distinct('category')->count('category'),
        ];
    }
}
