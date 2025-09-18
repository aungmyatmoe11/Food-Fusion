<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\MorphTo;

class Upload extends BaseModel
{
    protected $fillable = [
        'file_name',
        'file_path',
        'type',
        'file_type',
        'public_id',
        'uploadable_id',
        'uploadable_type',
        'expired_at',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
    ];

    public function uploadable(): MorphTo
    {
        return $this->morphTo();
    }
}
