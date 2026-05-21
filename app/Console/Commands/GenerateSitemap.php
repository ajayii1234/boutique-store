<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate sitemap';

    public function handle()
    {
        $sitemap = Sitemap::create();

        $sitemap->add(
            Url::create('/')
        );

        foreach (Category::all() as $category) {

            $sitemap->add(
                Url::create(
                    route('category.show', $category->slug)
                )
            );
        }

        foreach (Product::all() as $product) {

            $sitemap->add(
                Url::create(
                    route('products.show', $product->slug)
                )
            );
        }

        $sitemap->writeToFile(
            public_path('sitemap.xml')
        );

        $this->info('Sitemap generated.');
    }
}