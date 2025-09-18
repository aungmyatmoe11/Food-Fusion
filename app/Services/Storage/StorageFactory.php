<?php

namespace App\Services\Storage;

use App\Enums\Storage;
use InvalidArgumentException;

class StorageFactory
{
    protected array $storages = [];

    public function __construct(
        // protected S3StorageService $s3Storage,
        protected CloudinaryStorageService $cloudinaryStorage
    ) {
        $this->storages = [
            // Storage::S3() => $s3Storage,
            Storage::CLOUDINARY() => $cloudinaryStorage
        ];
    }

    public function make(string $driver): StorageServiceInterface
    {
        if (!isset($this->storages[$driver])) {
            throw new InvalidArgumentException("Storage driver [{$driver}] is not supported.");
        }

        return $this->storages[$driver];
    }

    public function getAvailableDrivers(): array
    {
        return array_keys($this->storages);
    }
}
