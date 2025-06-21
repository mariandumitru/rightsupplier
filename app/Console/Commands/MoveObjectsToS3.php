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
        $this->info('S3 config in Spatie job', json_encode([
                                                               'config_disk_region'     => config('filesystems.disks.s3.region'),
                                                               'env_AWS_DEFAULT_REGION' => env('AWS_DEFAULT_REGION'),
                                                           ]));

        Media::chunk(100, function ($media) {
            foreach ($media as $mediaItem) {
                $model = $mediaItem->model;
                if (is_null($model)) {
                    continue;
                }
                $pathToAFile    = $mediaItem->getPath();
                $collectionName = $mediaItem->collection_name;
                $model->addMedia($pathToAFile)->toMediaCollection($collectionName, 's3');
            }
        });
    }
}
