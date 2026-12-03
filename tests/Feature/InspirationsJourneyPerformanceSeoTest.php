<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Inspiration;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class InspirationsJourneyPerformanceSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_is_paginated_and_keeps_database_reads_bounded(): void
    {
        $this->seed(\Database\Seeders\InspirationSeeder::class);
        $queries = [];

        DB::listen(function (QueryExecuted $query) use (&$queries): void {
            $queries[] = strtolower($query->sql);
        });

        $this->get('/inspirations')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Index')
            ->has('articles.data', 20)
            ->missing('articles.data.0.content')
            ->missing('articles.data.0.content_blocks')
            ->where('articles.current_page', 1)
            ->where('articles.last_page', 2)
        );

        $inspirationReads = collect($queries)->filter(fn (string $sql) => str_contains($sql, 'inspirations'))->count();
        $this->assertSame(4, $inspirationReads, 'The index should keep its reads to featured, paginator count, page data and category aggregation.');

        $this->get('/inspirations?page=2')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('articles.data', 20)
            ->where('articles.current_page', 2)
            ->where('articles.last_page', 2)
        );
    }

    public function test_article_navigation_links_resolve_to_published_article_pages(): void
    {
        $previous = Inspiration::factory()->published()->create(['slug' => 'previous-story', 'published_at' => now()->subDays(3)]);
        $article = Inspiration::factory()->published()->create(['slug' => 'current-story', 'published_at' => now()->subDays(2)]);
        $next = Inspiration::factory()->published()->create(['slug' => 'next-story', 'published_at' => now()->subDay()]);

        $this->get('/inspirations/current-story')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Show')
            ->where('previousInspiration.slug', $previous->slug)
            ->where('nextInspiration.slug', $next->slug)
        );

        $this->get('/inspirations/'.$previous->slug)->assertOk()->assertInertia(fn (Assert $page) => $page->component('Inspirations/Show'));
        $this->get('/inspirations/'.$next->slug)->assertOk()->assertInertia(fn (Assert $page) => $page->component('Inspirations/Show'));
    }

    public function test_article_product_data_uses_eager_loading_with_bounded_query_count(): void
    {
        $article = Inspiration::factory()->published()->create([
            'slug' => 'product-query-story',
            'featured_product_slugs' => ['look-product-1', 'look-product-2', 'look-product-3'],
        ]);
        $brand = Brand::create(['name' => 'Test Brand', 'slug' => 'test-brand']);
        $category = Category::create(['name' => 'Test Category', 'slug' => 'test-category']);
        $subcategory = Subcategory::create(['category_id' => $category->id, 'name' => 'Test Subcategory', 'slug' => 'test-subcategory']);

        foreach (range(1, 9) as $index) {
            Product::create([
                'brand_id' => $brand->id,
                'category_id' => $category->id,
                'subcategory_id' => $subcategory->id,
                'type' => 'product',
                'name' => "Look Product {$index}",
                'slug' => "look-product-{$index}",
            ]);
        }

        $queries = [];
        DB::listen(function (QueryExecuted $query) use (&$queries): void {
            $queries[] = strtolower($query->sql);
        });

        $this->get('/inspirations/'.$article->slug)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('shopTheLookProducts', 3)
            ->has('showcaseProducts', 6)
            ->where('shopTheLookProducts.0.slug', 'look-product-1')
            ->missing('shopTheLookProducts.0.description')
        );

        $productReads = collect($queries)->filter(fn (string $sql) => str_contains($sql, 'products'))->count();
        $brandReads = collect($queries)->filter(fn (string $sql) => str_contains($sql, 'brands'))->count();
        $this->assertSame(2, $productReads, 'Shop the Look and showcase should each load products in a single query.');
        $this->assertSame(2, $brandReads, 'Brands should be eager-loaded once for each product collection.');
    }

    public function test_inspiration_pages_provide_the_data_and_tags_needed_for_seo(): void
    {
        $article = Inspiration::factory()->published()->create([
            'slug' => 'seo-editorial-story',
            'title' => 'Sculptural Interiors',
            'meta_title' => 'Sculptural Interiors | Covet House',
            'meta_description' => 'Explore sculptural luxury interiors by Covet House.',
            'featured_image' => '/images/seo-story.webp',
        ]);

        $this->get('/inspirations')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Index')
            ->has('articles.data')
        );

        $this->get('/inspirations/'.$article->slug)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Show')
            ->where('article.meta_title', 'Sculptural Interiors | Covet House')
            ->where('article.meta_description', 'Explore sculptural luxury interiors by Covet House.')
            ->where('article.featured_image', '/images/seo-story.webp')
        );

        $seoHead = file_get_contents(resource_path('js/components/PageSeoHead.vue'));
        $indexPage = file_get_contents(resource_path('js/pages/Inspirations/Index.vue'));
        $showPage = file_get_contents(resource_path('js/pages/Inspirations/Show.vue'));

        $this->assertNotFalse($seoHead);
        $this->assertNotFalse($indexPage);
        $this->assertNotFalse($showPage);
        $this->assertStringContainsString("rel: 'canonical'", $seoHead);
        $this->assertStringContainsString("property: 'og:title'", $seoHead);
        $this->assertStringContainsString("property: 'og:description'", $seoHead);
        $this->assertStringContainsString("property: 'og:image'", $seoHead);
        $this->assertStringContainsString("name: 'twitter:card'", $seoHead);
        $this->assertStringContainsString("'@type': 'Blog'", $indexPage);
        $this->assertStringContainsString("'@type': 'BlogPosting'", $showPage);
    }
}
