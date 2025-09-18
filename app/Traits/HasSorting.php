<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSorting
{
    // Define the LIFO scope (Last In First Out)
    public function scopeLIFO(Builder $query, string $column = 'created_at')
    {
        return $query->orderBy($column, 'desc');
    }

    // Define the FIFO scope (First In First Out)
    public function scopeFIFO(Builder $query, string $column = 'created_at')
    {
        return $query->orderBy($column, 'asc');
    }
}