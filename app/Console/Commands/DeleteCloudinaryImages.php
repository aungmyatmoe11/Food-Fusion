<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Cloudinary\Api\Admin\AdminApi;

class DeleteCloudinaryImages extends Command
{
    protected $signature = 'cloudinary:delete-all';
    protected $description = 'Delete all images from Cloudinary';

    public function handle()
    {
        $cloudinary = new AdminApi();

        try {
            // Get all image public IDs
            $resources = $cloudinary->assets([
                'type' => 'upload',
                'max_results' => 500, // Adjust as needed
            ]);

            if (!empty($resources['resources'])) {
                $publicIds = array_column($resources['resources'], 'public_id');

                // Delete all images
                $cloudinary->deleteAssets($publicIds);

                $this->info('✅ All Cloudinary images have been deleted.');
            } else {
                $this->info('No images found in Cloudinary.');
            }
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
        }
    }
}
