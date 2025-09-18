<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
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
            'event_date' => $this->event_date,
            'time' => $this->time,
            'location' => $this->location,
            'capacity' => [
                'max_participants' => $this->max_participants,
                'current_participants' => $this->current_participants,
                'available_spots' => $this->max_participants - $this->current_participants,
                'is_full' => $this->current_participants >= $this->max_participants,
            ],
            'image' => $this->image,
            'status' => [
                'is_active' => $this->is_active,
                'is_upcoming' => $this->event_date >= now(),
                'is_past' => $this->event_date < now(),
            ],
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
