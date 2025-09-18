<?php

namespace App\Models;

use App\Traits\HasPagination;
use App\Traits\HasSorting;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    use HasSorting, HasUlids, HasPagination;
}