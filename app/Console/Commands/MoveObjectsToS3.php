<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MoveObjectsToS3 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:move-objects-to-s3';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move objeects from DO Spaces to S3 storage';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $disk = Storage::disk('s3');
            $result = $disk->put('test-file.txt', 'test content');
            dd('Success: ' . $result);
        } catch (\Exception $e) {
            dd('Error: ' . $e->getMessage());
        }

        Media::chunk(100, function ($objects) {
            foreach ($objects as $object) {
                $object->move($object->model, $object->collection_name, 's3', $object->file_name);
            }
        });
    }
}
