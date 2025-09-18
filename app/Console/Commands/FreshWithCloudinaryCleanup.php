<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class FreshWithCloudinaryCleanup extends Command
{
    protected $signature = 'db:fresh-with-cloudinary {--admin : Restore the admin seeder}';
    protected $description = 'Fresh migration, delete Cloudinary images, and seed database';

    public function handle()
    {
        $this->info('⏳ Deleting Cloudinary images...');
        Artisan::call('cloudinary:delete-all');
        $this->info('✅ Cloudinary images deleted.');

        $this->info('⏳ Running fresh migration...');
        Artisan::call('migrate:fresh --force');
        $this->info('✅ Database migrated fresh.');

        $this->info('⏳ Seeding database...');
        Artisan::call('db:seed --force');
        $this->info('✅ Database seeded.');

        $this->info('🚀 All tasks completed successfully!');

        if ($this->option('admin')) {
            $this->info('Seeding admin data...');
            Artisan::call('app:admin-account-create');
            $this->info('✅ Admin seeder restored successfully.');
        }
    }
}