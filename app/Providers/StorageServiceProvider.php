<?php

namespace App\Providers;

use App\Enums\Storage;
use Illuminate\Support\ServiceProvider;
use App\Services\Storage\StorageServiceInterface;
use App\Services\Storage\S3StorageService;
use App\Services\Storage\CloudinaryStorageService;
use App\Services\Storage\StorageFactory;

class StorageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register individual storage services
        // $this->app->singleton(S3StorageService::class);
        $this->app->singleton(CloudinaryStorageService::class);

        // Register the storage factory
        $this->app->singleton(StorageFactory::class);

        // Register the default storage service
        $this->app->bind(StorageServiceInterface::class, function ($app) {
            $factory = $app->make(StorageFactory::class);
            $defaultDriver = config('filesystems.default', Storage::CLOUDINARY());

            return $factory->make($defaultDriver);
        });
    }
}
