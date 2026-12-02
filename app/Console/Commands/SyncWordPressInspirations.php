<?php

namespace App\Console\Commands;

use App\Models\Inspiration;
use App\Support\InspirationHtml;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class SyncWordPressInspirations extends Command
{
    protected $signature = 'inspirations:sync-wordpress {--limit= : Maximum number of published posts to import}';

    protected $description = 'Synchronize published WordPress posts into the local Inspirations editorial feed.';

    public function handle(): int
    {
        try {
            $connection = DB::connection('wordpress');
            $connection->getPdo();
        } catch (Throwable $exception) {
            report($exception);
            $this->error('WordPress database connection failed. Check DB_WORDPRESS settings and the database user host grants.');

            return self::FAILURE;
        }

        $categoryNames = $connection->table('term_relationships as tr')
            ->join('term_taxonomy as tt', function ($join) {
                $join->on('tt.term_taxonomy_id', '=', 'tr.term_taxonomy_id')
                    ->where('tt.taxonomy', '=', 'category');
            })
            ->join('terms as t', 't.term_id', '=', 'tt.term_id')
            ->selectRaw("tr.object_id, GROUP_CONCAT(DISTINCT t.name ORDER BY t.name SEPARATOR ', ') as categories")
            ->groupBy('tr.object_id');

        $posts = $connection->table('posts as p')
            ->leftJoinSub($categoryNames, 'wp_categories', fn ($join) => $join->on('wp_categories.object_id', '=', 'p.ID'))
            ->leftJoin('postmeta as thumb_meta', function ($join) {
                $join->on('thumb_meta.post_id', '=', 'p.ID')
                    ->where('thumb_meta.meta_key', '=', '_thumbnail_id');
            })
            ->leftJoin('posts as thumb', function ($join) {
                $join->on('thumb.ID', '=', 'thumb_meta.meta_value')
                    ->where('thumb.post_type', '=', 'attachment');
            })
            ->where('p.post_type', 'post')
            ->where('p.post_status', 'publish')
            ->where('p.post_password', '')
            ->select([
                'p.ID as wordpress_id', 'p.post_title', 'p.post_name', 'p.post_excerpt',
                'p.post_content', 'p.post_date', 'wp_categories.categories', 'thumb.guid as thumbnail_url',
            ])
            ->orderBy('p.ID');

        $limit = $this->option('limit');
        $processed = 0;
        $imported = 0;

        if ($limit !== null && (int) $limit > 0) {
            $posts->limit((int) $limit);
        }

        $posts->chunkById(200, function ($batch) use (&$processed, &$imported): void {
            foreach ($batch as $post) {
                $processed++;
                if (! filled($post->post_title) || ! filled($post->post_name) || ! filled($post->thumbnail_url)) {
                    continue;
                }

                $slug = Str::slug($post->post_name);
                $existing = Inspiration::where('wordpress_post_id', $post->wordpress_id)->first();
                if (! $existing && Inspiration::where('slug', $slug)->exists()) {
                    $slug = 'wordpress-'.$post->wordpress_id.'-'.$slug;
                }

                $excerpt = trim(strip_shortcodes(strip_tags((string) $post->post_excerpt)));
                if ($excerpt === '') {
                    $excerpt = Str::limit(trim(strip_shortcodes(strip_tags((string) $post->post_content))), 240);
                }

                $categories = collect(explode(',', (string) $post->categories))
                    ->map(fn (string $category) => trim($category))
                    ->filter()
                    ->unique()
                    ->values();

                Inspiration::updateOrCreate(
                    ['wordpress_post_id' => $post->wordpress_id],
                    [
                        'source' => 'wordpress',
                        'title' => trim(strip_tags((string) $post->post_title)),
                        'slug' => $existing?->slug ?? $slug,
                        'category' => $categories->isNotEmpty() ? $categories->implode(', ') : 'Uncategorized',
                        'excerpt' => $excerpt,
                        'content' => (string) $post->post_content,
                        'featured_image' => $post->thumbnail_url,
                        'gallery_images' => array_values(array_unique([
                            $post->thumbnail_url,
                            ...InspirationHtml::imageUrls($post->post_content),
                        ])),
                        'tags' => $categories->all(),
                        'author_name' => 'Covet House Editorial',
                        'is_featured' => false,
                        'status' => 'published',
                        'published_at' => Carbon::parse($post->post_date),
                        'meta_title' => trim(strip_tags((string) $post->post_title)),
                        'meta_description' => Str::limit($excerpt, 160),
                    ]
                );

                $imported++;
            }
        }, 'p.ID', 'wordpress_id');

        $this->info("WordPress sync finished: {$imported} posts imported/updated; {$processed} rows checked.");

        return self::SUCCESS;
    }
}
