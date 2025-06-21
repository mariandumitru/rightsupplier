<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MoveObjectsToS3 extends Command
{
    protected $signature = 'app:move-objects-to-s3 {--dry-run : Show what would be moved without actually moving} {--skip-orphaned : Skip media with null models}';
    protected $description = 'Move objects from DO Spaces to S3 storage with organized structure';

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $skipOrphaned = $this->option('skip-orphaned');

        if ($dryRun) {
            $this->info('🔍 DRY RUN MODE - No files will be moved');
        }

        // Force S3 configuration before starting
        $this->forceS3Config();

        $this->info('Starting migration to S3...');

        // Filter out orphaned media if requested
        $query = Media::query();
        if ($skipOrphaned) {
            $query->whereNotNull('model_type')->whereNotNull('model_id');
        }

        $totalCount = $query->count();
        $this->info("Total media files to process: {$totalCount}");

        $processed = 0;
        $successful = 0;
        $failed = 0;
        $skipped = 0;

        $query->chunk(50, function ($medias) use (&$processed, &$successful, &$failed, &$skipped, $dryRun, $skipOrphaned) {
            foreach ($medias as $media) {
                $processed++;

                try {
                    $this->info("[{$processed}] Processing media ID: {$media->id} - {$media->name}");

                    if ($media->disk === 's3') {
                        $this->warn("Media ID {$media->id} already on S3, skipping");
                        $skipped++;
                        continue;
                    }

                    // Check for orphaned media (null model)
                    if (!$media->model) {
                        if ($skipOrphaned) {
                            $this->warn("Media ID {$media->id} has null model, skipping");
                            $skipped++;
                            continue;
                        } else {
                            $this->error("Media ID {$media->id} has null model. Use --skip-orphaned to skip these.");
                            $failed++;
                            continue;
                        }
                    }

                    if (!$dryRun) {
                        // Manual approach since copy() has region issues
                        $this->moveMediaManually($media);
                        $successful++;
                        $this->info("✅ Successfully moved media ID: {$media->id}");
                    } else {
                        $newPath = $this->getNewS3Path($media);
                        $this->info("🔍 DRY RUN: Would move to S3 path: {$newPath}");
                        $successful++;
                    }

                } catch (\Exception $e) {
                    $failed++;
                    $this->error("❌ Failed to move media ID: {$media->id} - " . $e->getMessage());

                    \Log::error("Media migration failed", [
                        'media_id' => $media->id,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
        });

        $this->info("\n📊 Migration Summary:");
        $this->info("Processed: {$processed}");
        $this->info("Successful: {$successful}");
        $this->info("Failed: {$failed}");
        $this->info("Skipped: {$skipped}");

        if ($dryRun) {
            $this->info("\n🔍 This was a dry run. Run without --dry-run to perform actual migration.");
        }
    }

    private function forceS3Config()
    {
        // Clear any cached config
        \Artisan::call('config:clear');

        // Manually load and set S3 configuration
        $s3Config = [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
        ];

        // Force set the configuration
        config(['filesystems.disks.s3' => $s3Config]);

        $this->info("✅ S3 Config forced:");
        $this->info("   Region: " . $s3Config['region']);
        $this->info("   Bucket: " . $s3Config['bucket']);
        $this->info("   Key: " . substr($s3Config['key'], 0, 5) . "...");

        // Test S3 connection
        try {
            Storage::disk('s3')->put('test-connection.txt', 'test');
            Storage::disk('s3')->delete('test-connection.txt');
            $this->info("✅ S3 connection test successful\n");
        } catch (\Exception $e) {
            $this->error("❌ S3 connection test failed: " . $e->getMessage());
            exit(1);
        }
    }

    private function moveMediaManually(Media $media)
    {
        // Get the current file content
        $currentDisk = $media->disk;
        $currentPath = $media->getPathRelativeToRoot();

        if (!Storage::disk($currentDisk)->exists($currentPath)) {
            throw new \Exception("Source file does not exist: {$currentPath}");
        }

        // Get file content
        $fileContent = Storage::disk($currentDisk)->get($currentPath);

        // Generate new S3 path using your CustomPathGenerator
        $pathGenerator = app(\App\Services\CustomPathGenerator::class);
        $newPath = $pathGenerator->getPath($media) . $media->file_name;

        // Upload to S3
        Storage::disk('s3')->put($newPath, $fileContent, [
            'ContentType' => $media->mime_type,
            'CacheControl' => 'max-age=604800',
        ]);

        // Verify upload
        if (!Storage::disk('s3')->exists($newPath)) {
            throw new \Exception("Failed to upload to S3: {$newPath}");
        }

        // Update media record
        $media->update([
                           'disk' => 's3',
                           // Note: The file path in the database might need updating depending on your setup
                       ]);

        // Delete from old disk
        Storage::disk($currentDisk)->delete($currentPath);

        // Handle conversions if they exist
        $this->moveConversions($media, $currentDisk, $pathGenerator);
    }

    private function moveConversions(Media $media, $oldDisk, $pathGenerator)
    {
        if ($media->hasGeneratedConversions()) {
            $conversionsPath = $pathGenerator->getPathForConversions($media);

            foreach ($media->getGeneratedConversions() as $conversionName => $conversion) {
                try {
                    $oldConversionPath = $media->getPath($conversionName);
                    if (Storage::disk($oldDisk)->exists($oldConversionPath)) {
                        $conversionContent = Storage::disk($oldDisk)->get($oldConversionPath);
                        $newConversionPath = $conversionsPath . $media->getConversionFileName($conversionName);

                        Storage::disk('s3')->put($newConversionPath, $conversionContent);
                        Storage::disk($oldDisk)->delete($oldConversionPath);
                    }
                } catch (\Exception $e) {
                    $this->warn("Failed to move conversion {$conversionName}: " . $e->getMessage());
                }
            }
        }
    }

    private function getNewS3Path(Media $media): string
    {
        $pathGenerator = app(\App\Services\CustomPathGenerator::class);
        return $pathGenerator->getPath($media) . $media->file_name;
    }
}
