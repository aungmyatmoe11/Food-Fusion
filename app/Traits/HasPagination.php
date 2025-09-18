<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

trait HasPagination
{
    /**
     * Apply pagination globally
     */
    public function scopeApplyPagination(Builder $query, Request $request)
    {
        $perPage = min($request->input('per_page', 15), 50);
        return $request->boolean('withoutPaginate', false) ? $query->get() : $query->paginate($perPage);
    }
}
