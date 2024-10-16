<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * one time command
 */
class GenerateCategoriesSlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'categories:generate-slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        foreach (Category::all() as $category) {
            $slug = Str::slug(strtolower($category->name));
            $category->slug = $slug;
            $category->save();
        }
    }
}
