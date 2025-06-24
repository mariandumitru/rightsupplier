<?php

namespace App\Console\Commands;

use App\Models\Subcategory;
use Illuminate\Console\Command;

class UpdateImageUrl extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-image-url';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Subcategory::chunk(50, function ($subcategories) {

            foreach ($subcategories as $subcategory) {
                try {

                    $oldMedia               = $subcategory->getMedia('category_images')->first();
                    $image                  = $subcategory->addMediaFromUrl($subcategory->image_url)->toMediaCollection('category_images');
                    $subcategory->image_url = $image->getUrl();
                    $subcategory->save();

                    if (!is_null($oldMedia)) {
                        $oldMedia->delete();
                    }

                    $this->info(sprintf('Updated image_url of subcategory ID # %d with %s', $subcategory->id, $image->getUrl()));
                } catch (\Exception $e) {
                    $this->error('ERROR: ' . $e->getMessage());
                    $this->error(sprintf('ERROR while trying to update image_url of subcategory ID # %d with %s', $subcategory->id, $image->getUrl()));
                    continue;
                }
            }
        });
    }
}
