<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_returns_featured_and_lightweight_latest_articles(): void
    {
        BlogPost::factory()->published()->count(15)->create();
        $featured = BlogPost::factory()->published()->featured()->create([
            'title' => 'Featured design story',
            'horizontal_thumbnail' => 'https://www.covethouse.eu/blog/wp-content/uploads/horizontal-hero.webp',
        ]);

        $this->get('/blog')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('blog/Index')
            ->has('featuredPosts', 12)
            ->where('featuredPosts.0.id', $featured->id)
            ->where('featuredPosts.0.horizontal_thumbnail', $featured->horizontal_thumbnail)
            ->has('latestArticles', 12)
            ->missing('latestArticles.0.content')
            ->has('filters'));
    }

    public function test_blog_search_only_returns_published_matching_posts(): void
    {
        $match = BlogPost::factory()->published()->create(['title' => 'Modern architecture guide']);
        BlogPost::factory()->published()->create(['title' => 'A quiet bedroom']);
        BlogPost::factory()->draft()->create(['title' => 'Modern architecture draft']);

        $this->get('/blog?search=architecture')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('searchResults.total', 1)
            ->where('searchResults.data.0.id', $match->id)
            ->where('filters.search', 'architecture'));
    }

    public function test_blog_category_filters_published_posts(): void
    {
        $match = BlogPost::factory()->published()->create(['category' => 'Architecture']);
        BlogPost::factory()->published()->create(['category' => 'Lifestyle']);

        $this->get('/blog?category=Architecture')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('searchResults.total', 1)
            ->where('searchResults.data.0.id', $match->id));
    }

    public function test_post_page_hides_drafts_and_unknown_slugs(): void
    {
        $post = BlogPost::factory()->published()->create(['slug' => 'published-blog-story']);
        BlogPost::factory()->draft()->create(['slug' => 'draft-blog-story']);

        $this->get('/blog/published-blog-story')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('blog/Show')->where('post.slug', $post->slug)->has('relatedPosts'));
        $this->get('/blog/draft-blog-story')->assertNotFound();
        $this->get('/blog/missing-blog-story')->assertNotFound();
    }

    public function test_blog_uses_its_own_layout_and_other_public_pages_keep_their_routes(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Homepage'));
        $this->get('/inspirations')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Inspirations/Index'));
        $this->get('/all-products')->assertOk()->assertInertia(fn (Assert $page) => $page->component('products/Index'));

        $layout = file_get_contents(resource_path('js/layouts/BlogLayout.vue'));
        $indexPage = file_get_contents(resource_path('js/pages/blog/Index.vue'));
        $showPage = file_get_contents(resource_path('js/pages/blog/Show.vue'));

        $this->assertIsString($layout);
        $this->assertIsString($indexPage);
        $this->assertIsString($showPage);
        $this->assertStringContainsString('<BlogHeader', $layout);
        $this->assertStringContainsString('<Footer', $layout);
        $this->assertStringContainsString('layout: BlogLayout', $indexPage);
        $this->assertStringContainsString('layout: BlogLayout', $showPage);
        $this->assertStringNotContainsString('<BlogHeader', $indexPage);
        $this->assertStringNotContainsString('<BlogHeader', $showPage);
    }

    public function test_global_product_search_returns_real_matching_products(): void
    {
        $brand = Brand::create(['name' => 'Boca do Lobo', 'slug' => 'boca-do-lobo']);
        $category = Category::create(['name' => 'Tables', 'slug' => 'tables']);
        $subcategory = Subcategory::create(['category_id' => $category->id, 'name' => 'Center Tables', 'slug' => 'center-tables']);
        $product = Product::create([
            'brand_id' => $brand->id, 'category_id' => $category->id, 'subcategory_id' => $subcategory->id,
            'name' => 'Glance Mirror Table', 'slug' => 'glance-mirror-table', 'type' => 'product',
        ]);

        $this->getJson('/products/search?q=glance')->assertOk()
            ->assertJsonPath('data.0.id', $product->id)
            ->assertJsonPath('data.0.brand', 'Boca do Lobo')
            ->assertJsonPath('data.0.url', '/products/glance-mirror-table');
    }

    public function test_wordpress_import_removes_shortcodes_uses_inline_image_and_is_idempotent(): void
    {
        config(['database.connections.mysql_external' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => 'wp_', 'foreign_key_constraints' => true,
        ]]);
        DB::purge('mysql_external');
        $schema = Schema::connection('mysql_external');
        $schema->create('posts', function (Blueprint $table): void {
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
        $schema->create('postmeta', function (Blueprint $table): void {
            $table->increments('meta_id'); $table->unsignedBigInteger('post_id')->index();
            $table->string('meta_key')->nullable(); $table->longText('meta_value')->nullable();
        });
        $schema->create('terms', function (Blueprint $table): void {
            $table->unsignedBigInteger('term_id')->primary(); $table->string('name');
        });
        $schema->create('term_taxonomy', function (Blueprint $table): void {
            $table->unsignedBigInteger('term_taxonomy_id')->primary(); $table->unsignedBigInteger('term_id'); $table->string('taxonomy');
        });
        $schema->create('term_relationships', function (Blueprint $table): void {
            $table->unsignedBigInteger('object_id'); $table->unsignedBigInteger('term_taxonomy_id'); $table->integer('term_order')->default(0);
        });
        DB::connection('mysql_external')->table('posts')->insert([
            'ID' => 101, 'post_date' => '2026-11-20 10:30:00',
            'post_content' => '[vc_row][vc_column][vc_column_text]<p>Editorial story</p><img src="https://www.covethouse.eu/inspirations/wp-content/uploads/inline-cover.webp" alt="Cover">[/vc_column_text][/vc_column][/vc_row]',
            'post_title' => 'Imported Design Story', 'post_excerpt' => 'WordPress test excerpt', 'post_status' => 'publish',
            'post_name' => 'imported-design-story', 'post_type' => 'post', 'post_password' => '', 'guid' => '',
        ]);
        DB::connection('mysql_external')->table('posts')->insert([
            'ID' => 102, 'post_date' => '2026-11-19 10:30:00', 'post_content' => '<p>No image in this article.</p>',
            'post_title' => 'No Image Story', 'post_excerpt' => 'WordPress article without image', 'post_status' => 'publish',
            'post_name' => 'no-image-story', 'post_type' => 'post', 'post_password' => '', 'guid' => '',
        ]);
        DB::connection('mysql_external')->table('posts')->insert([
            'ID' => 500, 'post_date' => '2025-02-01 10:30:00', 'post_content' => '',
            'post_title' => 'Horizontal Hero', 'post_excerpt' => '', 'post_status' => 'inherit',
            'post_name' => 'horizontal-hero', 'post_type' => 'attachment', 'post_password' => '',
            'guid' => 'https://www.covethouse.eu/blog/wp-content/uploads/2025/02/horizontal-hero.webp',
        ]);
        DB::connection('mysql_external')->table('postmeta')->insert([
            ['post_id' => 101, 'meta_key' => 'horizontal_thumbnail', 'meta_value' => '500'],
            ['post_id' => 500, 'meta_key' => '_wp_attached_file', 'meta_value' => '2025/02/horizontal-hero.webp'],
        ]);

        $this->assertSame(2, DB::connection('mysql_external')->table('posts')->where('post_type', 'post')->count());
        $this->assertSame(1, DB::connection('mysql_external')->table('posts')->where('post_name', 'imported-design-story')->count());
        $this->artisan('blog:import-wp', ['--slug' => 'imported-design-story'])
            ->expectsOutputToContain('Imported or updated 1 blog post(s).')->assertExitCode(0);
        $this->artisan('blog:import-wp', ['--slug' => 'imported-design-story'])
            ->expectsOutputToContain('Imported or updated 1 blog post(s).')->assertExitCode(0);

        $this->assertDatabaseCount('blog_posts', 1);
        $post = BlogPost::firstOrFail();
        $this->assertSame('https://www.covethouse.eu/inspirations/wp-content/uploads/inline-cover.webp', $post->featured_image);
        $this->assertSame('https://www.covethouse.eu/blog/wp-content/uploads/2025/02/horizontal-hero.webp', $post->horizontal_thumbnail);
        $this->assertStringContainsString('<p>Editorial story</p>', $post->content);
        $this->assertStringNotContainsString('[vc_row]', $post->content);
        $this->assertSame(['https://www.covethouse.eu/inspirations/wp-content/uploads/inline-cover.webp'], $post->gallery_images);

        $this->artisan('blog:import-wp', ['--slug' => 'no-image-story'])->assertExitCode(0);
        $this->assertDatabaseHas('blog_posts', [
            'slug' => 'no-image-story',
            'featured_image' => '/images/homepage/category-grid/living-rooms.webp',
        ]);
    }
}
