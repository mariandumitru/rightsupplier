<?php

namespace App\Console\Commands;

use App\Models\Category;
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
                              Url::create(route('categories.index'))
                                 ->setPriority(1)
                                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
                          )
                          ->add(Url::create(route('pages.home'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
                          ->add(Url::create(route('pricing'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
                          ->add(Url::create(route('pages.credits'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
                          ->add(Url::create(route('how_it_works'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
                          ->add(Url::create(route('how_it_works.sellers'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
                          ->add(Url::create(route('how_it_works.buyers'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
                          ->add(Url::create(route('about'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
                          ->add(Url::create(route('contact'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));

        foreach (Category::all() as $category) {
            $sitemap->add(
                Url::create(route('demands.create', ['categorySlug' => $category->slug]))
                   ->setLastModificationDate($category->updated_at)
                   ->setPriority(1)
                   ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
            );
            $sitemap->add(
                Url::create(route('offerings.create', ['categorySlug' => $category->slug]))
                   ->setLastModificationDate($category->updated_at)
                   ->setPriority(1)
                   ->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS)
            );
        }
        $sitemap->writeToFile(public_path('rs-sitemap.xml'));
    }
}
