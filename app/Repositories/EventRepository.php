<?php

namespace App\Repositories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class EventRepository extends BaseRepository
{
    public function __construct(Event $model)
    {
        parent::__construct($model);
    }

    /**
     * Get active upcoming events
     */
    public function getUpcoming(int $limit = 3): Collection
    {
        return $this->model
            ->where('is_active', true)
            ->where('event_date', '>=', now())
            ->latest('event_date')
            ->limit($limit)
            ->get();
    }

    /**
     * Get all active events with pagination
     */
    public function getActive(int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->where('is_active', true)
            ->where('event_date', '>=', now())
            ->latest('event_date')
            ->paginate($perPage);
    }

    /**
     * Get events by date range
     */
    public function getByDateRange(Carbon $startDate, Carbon $endDate): Collection
    {
        return $this->model
            ->where('is_active', true)
            ->whereBetween('event_date', [$startDate, $endDate])
            ->orderBy('event_date')
            ->get();
    }

    /**
     * Get events by location
     */
    public function getByLocation(string $location, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->where('is_active', true)
            ->where('location', 'like', "%{$location}%")
            ->where('event_date', '>=', now())
            ->latest('event_date')
            ->paginate($perPage);
    }

    /**
     * Get events with available spots
     */
    public function getWithAvailableSpots(int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->where('is_active', true)
            ->where('event_date', '>=', now())
            ->whereRaw('current_participants < max_participants')
            ->latest('event_date')
            ->paginate($perPage);
    }

    /**
     * Register user for an event
     */
    public function registerParticipant(string $eventId): bool
    {
        $event = $this->findOrFail($eventId);
        
        if ($event->current_participants >= $event->max_participants) {
            return false; // Event is full
        }

        return $event->increment('current_participants');
    }

    /**
     * Cancel user registration for an event
     */
    public function cancelRegistration(string $eventId): bool
    {
        $event = $this->findOrFail($eventId);
        
        if ($event->current_participants <= 0) {
            return false; // No participants to cancel
        }

        return $event->decrement('current_participants');
    }

    /**
     * Get event statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_events' => $this->model->count(),
            'active_events' => $this->model->where('is_active', true)->count(),
            'upcoming_events' => $this->model->where('is_active', true)->where('event_date', '>=', now())->count(),
            'total_participants' => $this->model->sum('current_participants'),
            'max_capacity' => $this->model->sum('max_participants'),
        ];
    }
}
