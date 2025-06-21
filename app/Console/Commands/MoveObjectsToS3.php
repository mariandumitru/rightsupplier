<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MoveObjectsToS3 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:move-objects-to-s3 {--dry-run : Show what would be moved without actually moving}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move objects from DO Spaces to S3 storage';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Force refresh the S3 configuration
        $this->refreshS3Config();

        $dryRun = $this->option('dry-run');

        $this->info('Starting migration to S3...');

        Media::chunk(50, function ($medias) use ($dryRun) {
            foreach ($medias as $media) {
                if ($media->disk === 's3') {
                    $this->warn("Media ID {$media->id} already on S3, skipping");
                    continue;
                }

                try {
                    $this->info("Processing media ID: {$media->id} - {$media->name}");

                    if (!$dryRun) {
                        // The move method will use your CustomPathGenerator
                        $media->move($media->model, $media->collection_name, 's3', $media->file_name);
                        $this->info("✓ Successfully moved media ID: {$media->id}");
                    } else {
                        $this->info("DRY RUN: Would move media ID: {$media->id}");
                    }

                } catch (\Exception $e) {
                    $this->error("✗ Failed to move media ID: {$media->id} - " . $e->getMessage());
                }
            }
        });

        $this->info('Migration completed!');
    }

    private function refreshS3Config()
    {
        // Clear and reload config
        Artisan::call('config:clear');

        // Manually set the S3 config to ensure it's loaded
        config([
                   'filesystems.disks.s3.region' => env('AWS_DEFAULT_REGION'),
                   'filesystems.disks.s3.key'    => env('AWS_ACCESS_KEY_ID'),
                   'filesystems.disks.s3.secret' => env('AWS_SECRET_ACCESS_KEY'),
                   'filesystems.disks.s3.bucket' => env('AWS_BUCKET'),
               ]);

        $this->info('S3 configuration refreshed');
        $this->info('Region: ' . config('filesystems.disks.s3.region'));
    }
}
