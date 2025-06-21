<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MoveObjectsToS3 extends Command
{
    protected $signature   = 'app:move-objects-to-s3 {--dry-run : Show what would be moved without actually moving} {--skip-orphaned : Skip media with null models}';
    protected $description = 'Move objects from DO Spaces to S3 storage with organized structure';

    public function handle()
    {
        Media::chunk(100, function ($media) {

            /** @var Media $mediaItem */
            foreach ($media as $mediaItem) {
                try {
                    $model = $mediaItem->model;
                    if (is_null($model)) {
                        continue;
                    }
                    $pathToAFile = $mediaItem->getUrl();

                    if (is_null($pathToAFile)) {
                        continue;
                    }
                    $collectionName = $mediaItem->collection_name;
                    $model->addMedia($pathToAFile)->toMediaCollection($collectionName, 's3');
                } catch (\Exception $e) {
                    Log::error($e->getMessage());
                    $this->error("Error moving media ID {$mediaItem->id}: " . $e->getMessage());
                    continue;
                }

            }
        });
    }
}
