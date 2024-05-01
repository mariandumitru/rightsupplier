<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Subcategory;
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
        Sitemap::create()
               ->add($this->buildIndex(Category::all(), 'sitemap_categories.xml'))
               ->add(Url::create(route('categories.index'))->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/pricing')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/credits')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/how-it-works')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/how-it-works/sellers')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/how-it-works/buyers')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/about')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->add(Url::create('/contact')->setPriority(1)->setChangeFrequency(Url::CHANGE_FREQUENCY_ALWAYS))
               ->writeToFile(public_path('sitemap.xml'));
    }

    private function buildIndex($model, $path)
    {
        Sitemap::create()
               ->add($model)
               ->writeToFile(public_path($path));

        return $path;
    }
}
