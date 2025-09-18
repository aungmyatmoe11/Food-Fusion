<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Event;
use App\Models\NewsArticle;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Display the homepage with featured content.
     */
    public function index(): Response
    {
        // Get featured recipes
        $featuredRecipes = Recipe::published()
            ->featured()
            ->with('user')
            ->limit(6)
            ->get()
            ->map(function ($recipe) {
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

        // Get upcoming events
        $upcomingEvents = Event::active()
            ->upcoming()
            ->orderBy('event_date')
            ->limit(3)
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'description' => $event->description,
                    'event_date' => $event->event_date->format('Y-m-d'),
                    'time' => $event->time,
                    'location' => $event->location,
                    'max_participants' => $event->max_participants,
                    'current_participants' => $event->current_participants,
                    'image' => $event->image,
                ];
            });

        // Get culinary news
        $culinaryNews = NewsArticle::published()
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($article) {
                return [
                    'id' => $article->id,
                    'title' => $article->title,
                    'summary' => $article->summary,
                    'read_time' => $article->read_time,
                    'category' => $article->category,
                    'image' => $article->image,
                ];
            });

        return Inertia::render('HomePage', [
            'featuredRecipes' => $featuredRecipes,
            'upcomingEvents' => $upcomingEvents,
            'culinaryNews' => $culinaryNews,
        ]);
    }
}
