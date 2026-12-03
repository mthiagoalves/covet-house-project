<?php

namespace Tests\Feature;

use App\Models\Inspiration;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use Database\Seeders\InspirationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class InspirationTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_renders_all_published_articles_including_featured_story(): void
    {
        $featured = Inspiration::factory()->published()->featured()->create(['title' => 'Featured living room', 'category' => 'Bathroom']);
        Inspiration::factory()->published()->create(['category' => 'Living Room']);
        Inspiration::factory()->draft()->create();
        Inspiration::factory()->create(['status' => 'published', 'published_at' => now()->addDay()]);

        $this->get('/inspirations')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Index')
            ->has('articles.data', 2)
            ->where('featuredArticle.id', $featured->id)
            ->has('categories', 2)
            ->where('categories.1', 'Living Room')
            ->where('filters.search', '')
        );
    }

    public function test_index_filters_published_articles_by_category(): void
    {
        $living = Inspiration::factory()->published()->create(['category' => 'Living Room']);
        Inspiration::factory()->published()->create(['category' => 'Bedroom']);

        $this->get('/inspirations?category=Living%20Room')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('articles.data', 1)
            ->where('articles.data.0.id', $living->id)
            ->where('filters.category', 'Living Room')
        );
    }

    public function test_index_payload_contains_thumbnails_without_heavy_article_columns(): void
    {
        $first = Inspiration::factory()->published()->create(['featured_image' => 'https://www.covethouse.eu/inspirations/wp-content/uploads/story-one.webp']);
        $second = Inspiration::factory()->published()->create(['featured_image' => '/images/homepage/category-grid/living-rooms.webp']);

        $this->get('/inspirations')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('articles.data', 2)
            ->where('articles.data.0.featured_image', $second->featured_image)
            ->where('articles.data.1.featured_image', $first->featured_image)
            ->missing('articles.data.0.content')
            ->missing('articles.data.0.content_blocks')
            ->missing('articles.data.0.gallery_images')
            ->missing('articles.data.0.tags')
        );
    }

    public function test_index_search_matches_title_or_excerpt_and_excludes_drafts(): void
    {
        $match = Inspiration::factory()->published()->create(['title' => 'Sculptural dining room', 'excerpt' => 'A warm and elegant space']);
        Inspiration::factory()->published()->create(['title' => 'A quiet bedroom', 'excerpt' => 'Sculptural details throughout']);
        Inspiration::factory()->draft()->create(['title' => 'Sculptural draft story']);

        $this->get('/inspirations?search=sculptural')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('articles.data', 2)
            ->where('filters.search', 'sculptural')
        );
    }

    public function test_index_paginates_articles(): void
    {
        Inspiration::factory()->published()->count(25)->create();

        $this->get('/inspirations')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('articles.data', 20)
            ->where('articles.per_page', 20)
            ->where('articles.total', 25)
            ->where('articles.current_page', 1)
            ->where('articles.last_page', 2)
        );

        $this->get('/inspirations?page=2')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('articles.data', 5)
            ->where('articles.current_page', 2)
            ->where('articles.per_page', 20)
        );
    }

    public function test_load_more_pagination_preserves_category_and_search_filters(): void
    {
        Inspiration::factory()->published()->count(45)->create([
            'category' => 'Living Room',
            'excerpt' => 'Curated spaces with sculptural design details.',
        ]);
        Inspiration::factory()->published()->count(2)->create([
            'category' => 'Bedroom',
            'excerpt' => 'A quiet bedroom story.',
        ]);

        $response = $this->get('/inspirations?page=2&category=Living%20Room&search=curated');

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Index')
            ->has('articles.data', 20)
            ->where('articles.current_page', 2)
            ->where('articles.per_page', 20)
            ->where('articles.total', 45)
            ->where('filters.category', 'Living Room')
            ->where('filters.search', 'curated')
        );

        $nextPageUrl = data_get($response->viewData('page'), 'props.articles.next_page_url');
        parse_str((string) parse_url((string) $nextPageUrl, PHP_URL_QUERY), $nextPageQuery);

        $this->assertSame('Living Room', $nextPageQuery['category'] ?? null);
        $this->assertSame('curated', $nextPageQuery['search'] ?? null);
        $this->assertSame('3', $nextPageQuery['page'] ?? null);
    }

    public function test_index_room_tiles_point_to_existing_image_assets(): void
    {
        $this->assertFileExists(public_path('images/homepage/category-grid/kids-rooms.webp'));
        $this->assertFileExists(public_path('images/homepage/category-grid/master-bedrooms.webp'));

        $page = file_get_contents(resource_path('js/components/inspirations/InspirationRoomGrid.vue'));

        $this->assertNotFalse($page);
        $this->assertStringContainsString('/images/homepage/category-grid/kids-rooms.webp', $page);
        $this->assertStringContainsString('/images/homepage/category-grid/master-bedrooms.webp', $page);
    }

    public function test_import_uses_first_inline_image_when_wordpress_post_has_no_thumbnail_id(): void
    {
        config(['database.connections.mysql_external' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => 'wp_',
            'foreign_key_constraints' => true,
        ]]);
        DB::purge('mysql_external');

        $schema = Schema::connection('mysql_external');
        $schema->create('posts', function ($table): void {
            $table->unsignedBigInteger('ID')->primary();
            $table->dateTime('post_date')->nullable();
            $table->longText('post_content')->nullable();
            $table->string('post_title')->default('');
            $table->text('post_excerpt')->nullable();
            $table->string('post_status')->default('publish');
            $table->string('post_name')->default('');
            $table->string('post_type')->default('post');
            $table->string('post_password')->default('');
            $table->text('guid')->nullable();
        });
        $schema->create('postmeta', function ($table): void {
            $table->increments('meta_id');
            $table->unsignedBigInteger('post_id')->index();
            $table->string('meta_key')->nullable();
            $table->longText('meta_value')->nullable();
        });
        $schema->create('terms', function ($table): void {
            $table->unsignedBigInteger('term_id')->primary();
            $table->string('name');
        });
        $schema->create('term_taxonomy', function ($table): void {
            $table->unsignedBigInteger('term_taxonomy_id')->primary();
            $table->unsignedBigInteger('term_id');
            $table->string('taxonomy');
        });
        $schema->create('term_relationships', function ($table): void {
            $table->unsignedBigInteger('object_id');
            $table->unsignedBigInteger('term_taxonomy_id');
            $table->integer('term_order')->default(0);
        });

        DB::connection('mysql_external')->table('posts')->insert([
            'ID' => 901,
            'post_date' => '2026-11-20 10:30:00',
            'post_content' => '<p>Editorial text</p><img src="https://www.covethouse.eu/inspirations/wp-content/uploads/inline-cover.webp" alt="Cover">',
            'post_title' => 'Inline Cover Test',
            'post_excerpt' => 'Article without a WordPress thumbnail.',
            'post_status' => 'publish',
            'post_name' => 'inline-cover-test',
            'post_type' => 'post',
            'post_password' => '',
            'guid' => '',
        ]);

        $this->artisan('inspirations:import-wp', ['--slug' => 'inline-cover-test'])->assertExitCode(0);

        $this->assertDatabaseHas('inspirations', [
            'wordpress_post_id' => 901,
            'featured_image' => 'https://www.covethouse.eu/inspirations/wp-content/uploads/inline-cover.webp',
        ]);
    }

    public function test_show_renders_published_article_and_up_to_three_related_articles(): void
    {
        $previous = Inspiration::factory()->published()->create(['published_at' => now()->subDays(4)]);
        $article = Inspiration::factory()->published()->create([
            'slug' => 'the-art-of-sculptural-design', 'category' => 'Living Room',
            'content' => '<p>Safe story</p><script>alert(1)</script>',
            'published_at' => now()->subDays(2),
            'content_blocks' => [
                ['heading' => 'Sculptural detail', 'image' => '/images/test.webp', 'body' => '<p>Safe block</p><script>alert(1)</script>'],
                ['heading' => 'Unsafe image', 'image' => 'javascript:alert(1)'],
            ],
            'featured_product_slugs' => ['feature-product-1', 'feature-product-2', 'feature-product-3'],
        ]);
        $next = Inspiration::factory()->published()->create(['published_at' => now()->subDay()]);
        Inspiration::factory()->published()->count(4)->create(['category' => 'Living Room']);
        Inspiration::factory()->published()->create(['category' => 'Bedroom']);

        $brand = Brand::create(['name' => 'Covet House', 'slug' => 'covet-house-test']);
        $category = Category::create(['name' => 'Mirrors', 'slug' => 'mirrors-test']);
        $subcategory = Subcategory::create(['category_id' => $category->id, 'name' => 'Wall Mirrors', 'slug' => 'wall-mirrors-test']);
        foreach (range(1, 9) as $index) {
            Product::create([
                'brand_id' => $brand->id,
                'category_id' => $category->id,
                'subcategory_id' => $subcategory->id,
                'type' => 'product',
                'name' => "Feature Product {$index}",
                'slug' => "feature-product-{$index}",
            ]);
        }

        $this->get('/inspirations/the-art-of-sculptural-design')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Show')
            ->where('article.id', $article->id)
            ->where('article.content', '<p>Safe story</p>')
            ->where('article.content_blocks.0.body', '<p>Safe block</p>')
            ->missing('article.content_blocks.1.image')
            ->where('previousInspiration.id', $previous->id)
            ->where('nextInspiration.id', $next->id)
            ->has('relatedInspirations', 3)
            ->missing('relatedInspirations.0.content')
            ->has('shopTheLookProducts', 3)
            ->where('shopTheLookProducts.0.slug', 'feature-product-1')
            ->has('showcaseProducts', 6)
            ->has('productCategories')
        );
    }

    public function test_show_falls_back_to_available_products_when_featured_slugs_do_not_match(): void
    {
        $article = Inspiration::factory()->published()->create([
            'slug' => 'eden-center-table-iconic-nature-creation',
            'featured_product_slugs' => ['product-slug-not-in-catalogue'],
        ]);
        $brand = Brand::create(['name' => 'Covet House', 'slug' => 'fallback-brand']);
        $category = Category::create(['name' => 'Tables', 'slug' => 'fallback-tables']);
        $subcategory = Subcategory::create(['category_id' => $category->id, 'name' => 'Center Tables', 'slug' => 'fallback-center-tables']);
        Product::create([
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'subcategory_id' => $subcategory->id,
            'type' => 'product',
            'name' => 'Fallback Center Table',
            'slug' => 'fallback-center-table',
        ]);

        $this->get('/inspirations/'.$article->slug)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Show')
            ->has('shopTheLookProducts', 1)
            ->where('shopTheLookProducts.0.slug', 'fallback-center-table')
            ->has('showcaseProducts', 0)
        );
    }

    public function test_show_renders_without_shop_products_when_catalog_is_empty(): void
    {
        $article = Inspiration::factory()->published()->create(['slug' => 'story-with-empty-catalog']);

        $this->get('/inspirations/'.$article->slug)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Inspirations/Show')
            ->has('shopTheLookProducts', 0)
            ->has('showcaseProducts', 0)
        );
    }

    public function test_drafts_future_articles_and_unknown_slugs_return_404(): void
    {
        Inspiration::factory()->draft()->create(['slug' => 'draft-story']);
        Inspiration::factory()->create(['slug' => 'future-story', 'status' => 'published', 'published_at' => now()->addDay()]);

        $this->get('/inspirations/draft-story')->assertNotFound();
        $this->get('/inspirations/future-story')->assertNotFound();
        $this->get('/inspirations/does-not-exist')->assertNotFound();
    }

    public function test_seeder_is_idempotent_and_populates_forty_published_articles(): void
    {
        $this->seed(InspirationSeeder::class);
        $this->seed(InspirationSeeder::class);

        $this->assertDatabaseCount('inspirations', 40);
        $this->assertSame(40, Inspiration::published()->count());
        $this->assertSame(1, Inspiration::featured()->count());

        $sculptural = Inspiration::where('slug', 'the-art-of-sculptural-design')->firstOrFail();
        $this->assertNotEmpty($sculptural->subtitle);
        $this->assertCount(3, $sculptural->content_blocks);
        $this->assertSame(['glance-mirror', 'lapiaz-sideboard', 'sky-one-plane-bed'], $sculptural->featured_product_slugs);
    }
}
