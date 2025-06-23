<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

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
        $category  = Category::find(8);
        dd($category->getMedia('category_images')->first());
        Category::chunk(50, function ($categories) {

            /** @var Category $mediaItem */
            foreach ($categories as $category) {
                try {
                    $imageUrl            = $category->getFirstMediaUrl('category_images');
                    if ($category->id === 8) {
                        dd($category->getMedia('category_images')->first());
                    }

                    $category->image_url = $imageUrl;
                    $category->save();

                    $this->info(sprintf('Updated image_url of category ID # %d with %s', $category->id, $imageUrl));
                } catch (\Exception $e) {
                    $this->error('ERROR: ' . $e->getMessage());
                    $this->error(sprintf('ERROR while trying to update image_url of category ID # %d with %s', $category->id, $imageUrl));
                    continue;
                }
            }
        });

        Subcategory::chunk(50, function ($subcategories) {

            /** @var Subcategory $mediaItem */
            foreach ($subcategories as $subcategory) {
                try {
                    $imageUrl               = $subcategory->getFirstMediaUrl('subcategory_images');
                    $subcategory->image_url = $imageUrl;
                    $subcategory->save();

                    $this->info(sprintf('Updated image_url of subcategory ID # %d with %s', $subcategory->id, $imageUrl));
                } catch (\Exception $e) {
                    $this->error('ERROR: ' . $e->getMessage());
                    $this->error(sprintf('ERROR while trying to update image_url of subcategory ID # %d with %s', $subcategory->id, $imageUrl));
                    continue;
                }
            }
        });
    }
}
