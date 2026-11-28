<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\CataloguesAndEbooks;
use App\Models\Product;
use App\Models\Project;
use App\Models\Showroom;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = Cache::remember('public-sitemap-urls', now()->addHours(6), function () {
            $baseUrl = rtrim(config('app.url'), '/');
            $staticPaths = [
                '/', '/all-products', '/new-products', '/about', '/contact-us', '/privacy-policy',
                '/interior-design-service', '/customer-service', '/brands',
                '/showrooms', '/catalogues-and-ebooks', '/projects-houses',
            ];

            $urls = collect($staticPaths)->map(fn (string $path) => $baseUrl.$path);

            foreach ([
                [Product::class, '/products/'],
                [Category::class, '/category/'],
                [Brand::class, '/brands/'],
                [Showroom::class, '/showrooms/'],
                [CataloguesAndEbooks::class, '/catalogues-and-ebooks/'],
                [Project::class, '/projects-houses/'],
            ] as [$model, $prefix]) {
                $urls = $urls->concat(
                    $model::query()->select('slug')->orderBy('slug')->pluck('slug')
                        ->map(fn (string $slug) => $baseUrl.$prefix.rawurlencode($slug))
                );
            }

            return $urls->unique()->values()->all();
        });

        return response()->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
