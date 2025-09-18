<?php

namespace App\Traits;

use App\Enums\LogType;
use App\Services\LogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

trait Loggable
{
    // public static function bootLoggable()
    // {
    //     static::created(function (Model $model) {
    //         LogService::log($model, LogType::CREATED(), null, $model->toArray());
    //     });

    //     static::updated(function (Model $model) {
    //         LogService::log($model, LogType::UPDATED(), $model->getOriginal(), $model->getChanges());
    //     });

    //     static::deleted(function (Model $model) {
    //         LogService::log($model, LogType::DELETED(), $model->toArray(), null);
    //     });
    // }


    // /**
    //  * Get the authenticated user based on the guard
    //  */
    // public static function getAuthenticatedUser()
    // {
    //     // Check which guard is being used
    //     if (Auth::guard('web')->check()) {
    //         return Auth::guard('web')->user();
    //     }

    //     if (Auth::guard('patient')->check()) {
    //         return Auth::guard('patient')->user();
    //     }

    //     if (Auth::guard('doctor')->check()) {
    //         return Auth::guard('doctor')->user();
    //     }

    //     return null; // Return null if no authenticated user is found
    // }
}