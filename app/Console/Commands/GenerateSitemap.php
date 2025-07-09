<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-sitemap';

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
        $sitemap = Sitemap::create()
                          ->add(
                              Url::create('https://rightsupplier.eu/categories')
                                 ->setPriority(1)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
                          )
                          ->add(
                              Url::create('https://rightsupplier.eu')
                                 ->setPriority(1)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
                          )
                          ->add(
                              Url::create('https://rightsupplier.eu/pricing')
                                 ->setPriority(0.5)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                          )
                          ->add(
                              Url::create('https://rightsupplier.eu/credits')
                                 ->setPriority(0.5)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                          )
                          ->add(
                              Url::create('https://rightsupplier.eu/how-it-works/sellers')
                                 ->setPriority(0.7)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                          )
                          ->add(
                              Url::create('https://rightsupplier.eu/how-it-works/buyers')
                                 ->setPriority(0.7)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
                          )
                          ->add(
                              Url::create('https://rightsupplier.eu/contact')
                                 ->setPriority(0.5)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY)
                          )
                          ->add(
                              Url::create('https://rightsupplier.eu/blog/posts')
                                 ->setPriority(0.5)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
                          );

        foreach (Category::all() as $category) {
            $sitemap->add(
                Url::create(sprintf('https://rightsupplier.eu/categories/%s', $category->slug))
                   ->setLastModificationDate($category->updated_at)
                   ->setPriority(1)
                   ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
            );
        }

        foreach (Post::all() as $post) {
            $sitemap->add(
                Url::create(sprintf('https://rightsupplier.eu/blog/posts/%s', $post->slug))
                   ->setLastModificationDate($post->updated_at)
                   ->setPriority(1)
                   ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
            );
        }
        $sitemap->writeToFile(public_path('sitemap-v4.xml'));
    }
}
