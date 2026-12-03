<?php

namespace Tests\Feature;

use App\Models\Inspiration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ImportWordpressInspirationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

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
            $table->unsignedBigInteger('post_author')->default(1);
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
            $table->bigIncrements('meta_id');
            $table->unsignedBigInteger('post_id')->index();
            $table->string('meta_key')->nullable();
            $table->longText('meta_value')->nullable();
        });
        $schema->create('terms', function ($table): void {
            $table->unsignedBigInteger('term_id')->primary();
            $table->string('name');
            $table->string('slug');
            $table->unsignedBigInteger('term_group')->default(0);
        });
        $schema->create('term_taxonomy', function ($table): void {
            $table->unsignedBigInteger('term_taxonomy_id')->primary();
            $table->unsignedBigInteger('term_id');
            $table->string('taxonomy');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('parent')->default(0);
            $table->unsignedBigInteger('count')->default(0);
        });
        $schema->create('term_relationships', function ($table): void {
            $table->unsignedBigInteger('object_id');
            $table->unsignedBigInteger('term_taxonomy_id');
            $table->integer('term_order')->default(0);
            $table->primary(['object_id', 'term_taxonomy_id']);
        });

        $this->addAttachment(200, 'https://www.covethouse.eu/inspirations/wp-content/uploads/feature.webp', '2026/12/feature.webp');
        $this->addAttachment(201, 'https://www.covethouse.eu/inspirations/wp-content/uploads/editorial.webp', '2026/12/editorial.webp');
        $this->addAttachment(202, 'https://www.covethouse.eu/inspirations/wp-content/uploads/product.webp', '2026/12/product.webp');

        DB::connection('mysql_external')->table('terms')->insert([
            ['term_id' => 1, 'name' => 'By Room', 'slug' => 'by-room'],
            ['term_id' => 2, 'name' => 'Living Rooms', 'slug' => 'living-rooms'],
            ['term_id' => 3, 'name' => 'Sculptural Design', 'slug' => 'sculptural-design'],
        ]);
        DB::connection('mysql_external')->table('term_taxonomy')->insert([
            ['term_taxonomy_id' => 11, 'term_id' => 1, 'taxonomy' => 'category'],
            ['term_taxonomy_id' => 12, 'term_id' => 2, 'taxonomy' => 'category'],
            ['term_taxonomy_id' => 13, 'term_id' => 3, 'taxonomy' => 'post_tag'],
        ]);

        $this->addWpPost(
            100,
            'The Art of Sculptural Design',
            'the-art-of-sculptural-design',
            '2026-11-20 10:30:00',
            '[vc_row][vc_column_text]<h2>Glance Mirror</h2><p>Furniture can become art through thoughtful craft.</p>[/vc_column_text][vc_single_image image="201" img_title="Glance Mirror by Boca do Lobo"]<p><img src="/wp-content/uploads/editorial.webp" alt="Living room composition"></p>[/vc_column][/vc_row]'
        );
        $this->addWpPost(101, 'A Later Published Article', 'later-published-article', '2026-11-22 10:30:00', '<p>A second editorial story.</p>');
        $this->addWpPost(102, 'A Draft Article', 'draft-article', '2026-11-23 10:30:00', '<p>This must stay private.</p>', 'draft');

        $wp = DB::connection('mysql_external');
        $wp->table('postmeta')->insert([
            ['post_id' => 100, 'meta_key' => '_thumbnail_id', 'meta_value' => '200'],
            ['post_id' => 100, 'meta_key' => 'inspiration_subtitle', 'meta_value' => 'Where furniture becomes art'],
            ['post_id' => 100, 'meta_key' => '_inspiration_subtitle', 'meta_value' => 'field_123'],
            ['post_id' => 100, 'meta_key' => '_yoast_wpseo_title', 'meta_value' => 'Sculptural Design | Covet House'],
            ['post_id' => 100, 'meta_key' => '_yoast_wpseo_metadesc', 'meta_value' => 'Explore sculptural luxury interiors.'],
            ['post_id' => 100, 'meta_key' => 'product_namecategory', 'meta_value' => 'Glance Mirror'],
            ['post_id' => 100, 'meta_key' => 'product_link', 'meta_value' => 'https://www.covethouse.eu/products/glance-mirror-boca'],
            ['post_id' => 100, 'meta_key' => 'product_image', 'meta_value' => '202'],
        ]);
        $wp->table('term_relationships')->insert([
            ['object_id' => 100, 'term_taxonomy_id' => 11, 'term_order' => 0],
            ['object_id' => 100, 'term_taxonomy_id' => 12, 'term_order' => 1],
            ['object_id' => 100, 'term_taxonomy_id' => 13, 'term_order' => 0],
        ]);

        $this->createLocalProduct('Glance Mirror', 'glance-mirror');
    }

    public function test_import_maps_real_wordpress_fields_and_cleans_visual_builder_shortcodes(): void
    {
        $this->artisan('inspirations:import-wp', ['--slug' => 'the-art-of-sculptural-design'])
            ->assertExitCode(0);

        $article = Inspiration::query()->where('wordpress_post_id', 100)->firstOrFail();
        $this->assertSame('wordpress', $article->source);
        $this->assertSame('Living Room', $article->category);
        $this->assertSame('Where furniture becomes art', $article->subtitle);
        $this->assertSame('Sculptural Design | Covet House', $article->meta_title);
        $this->assertSame('https://www.covethouse.eu/inspirations/wp-content/uploads/2026/12/feature.webp', $article->featured_image);
        $this->assertContains('Sculptural Design', $article->tags);
        $this->assertContains('glance-mirror', $article->featured_product_slugs);
        $this->assertStringNotContainsString('[vc_', $article->content);
        $this->assertStringContainsString('<h2>Glance Mirror</h2>', $article->content);
        $this->assertContains('https://www.covethouse.eu/inspirations/wp-content/uploads/editorial.webp', $article->gallery_images);
        $this->assertNotEmpty($article->content_blocks);
        $this->assertSame('Glance Mirror', $article->content_blocks[0]['heading']);
        $this->assertSame('2026-11-20 10:30:00', $article->published_at->format('Y-m-d H:i:s'));
        $this->assertDatabaseMissing('inspirations', ['wordpress_post_id' => 102]);
    }

    public function test_import_is_idempotent_and_slug_option_selects_only_one_article(): void
    {
        $this->artisan('inspirations:import-wp', ['--slug' => 'the-art-of-sculptural-design'])->assertExitCode(0);
        DB::connection('mysql_external')->table('posts')->where('ID', 100)->update(['post_title' => 'Updated Sculptural Article']);
        $this->artisan('inspirations:import-wp', ['--slug' => 'the-art-of-sculptural-design'])->assertExitCode(0);

        $this->assertDatabaseCount('inspirations', 1);
        $this->assertDatabaseHas('inspirations', ['wordpress_post_id' => 100, 'title' => 'Updated Sculptural Article']);
    }

    public function test_limit_chunking_and_clean_mock_only_remove_seeded_dashboard_rows(): void
    {
        Inspiration::factory()->create([
            'slug' => 'a-pop-of-colourful-interior-design',
            'source' => 'dashboard',
        ]);
        Inspiration::factory()->create([
            'slug' => 'editorial-created-in-dashboard',
            'source' => 'dashboard',
        ]);

        $this->artisan('inspirations:import-wp', ['--limit' => 1, '--chunk' => 1, '--clean-mock' => true])
            ->assertExitCode(0);

        $this->assertDatabaseMissing('inspirations', ['slug' => 'a-pop-of-colourful-interior-design']);
        $this->assertDatabaseHas('inspirations', ['slug' => 'editorial-created-in-dashboard']);
        $this->assertDatabaseCount('inspirations', 2);
        $this->assertDatabaseHas('inspirations', ['wordpress_post_id' => 101]);

        $this->artisan('inspirations:import-wp', ['--slug' => 'the-art-of-sculptural-design', '--chunk' => 1])
            ->assertExitCode(0);
        $this->assertDatabaseHas('inspirations', ['wordpress_post_id' => 100, 'slug' => 'the-art-of-sculptural-design']);
    }

    private function addWpPost(int $id, string $title, string $slug, string $date, string $content, string $status = 'publish'): void
    {
        DB::connection('mysql_external')->table('posts')->insert([
            'ID' => $id,
            'post_date' => $date,
            'post_content' => $content,
            'post_title' => $title,
            'post_excerpt' => '',
            'post_status' => $status,
            'post_name' => $slug,
            'post_type' => 'post',
            'post_password' => '',
            'guid' => '',
        ]);
    }

    private function addAttachment(int $id, string $guid, string $path): void
    {
        $this->addWpPost($id, 'Attachment', 'attachment-'.$id, '2026-11-01 00:00:00', '', 'inherit');
        DB::connection('mysql_external')->table('posts')->where('ID', $id)->update(['post_type' => 'attachment', 'guid' => $guid]);
        DB::connection('mysql_external')->table('postmeta')->insert([
            'post_id' => $id,
            'meta_key' => '_wp_attached_file',
            'meta_value' => $path,
        ]);
    }

    private function createLocalProduct(string $name, string $slug): void
    {
        $now = now();
        $brandId = DB::table('brands')->insertGetId(['name' => 'Boca do Lobo', 'slug' => 'boca-do-lobo', 'created_at' => $now, 'updated_at' => $now]);
        $categoryId = DB::table('categories')->insertGetId(['name' => 'Mirrors', 'slug' => 'mirrors', 'created_at' => $now, 'updated_at' => $now]);
        $subcategoryId = DB::table('subcategories')->insertGetId(['category_id' => $categoryId, 'name' => 'Wall Mirrors', 'slug' => 'wall-mirrors', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('products')->insert([
            'brand_id' => $brandId,
            'category_id' => $categoryId,
            'subcategory_id' => $subcategoryId,
            'type' => 'product',
            'name' => $name,
            'slug' => $slug,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
