<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Support\InspirationHtml;
use Illuminate\Console\Command;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ImportWordpressBlogPosts extends Command
{
    protected $signature = 'blog:import-wp {--limit= : Maximum number of most recent articles} {--slug= : Import one WordPress post slug} {--chunk=100 : Number of posts read per batch}';

    protected $description = 'Import published WordPress blog articles into the local blog_posts table.';

    private const FALLBACK_IMAGE = '/images/homepage/category-grid/living-rooms.webp';

    public function handle(): int
    {
        $slug = trim((string) $this->option('slug'));
        $connectionName = $this->findSourceConnection($slug);
        if (! $connectionName) {
            $this->error('Could not connect to mysql_external or mysql_wp_local, or neither database contains published WordPress posts.');

            return self::FAILURE;
        }

        $connection = DB::connection($connectionName);
        $chunkSize = max(1, min((int) $this->option('chunk'), 1000));
        $limit = $this->option('limit') !== null ? max(1, (int) $this->option('limit')) : null;

        $this->info("Reading WordPress posts from {$connectionName} in batches of {$chunkSize}.");

        $imported = 0;
        $offset = 0;
        while ($limit === null || $imported < $limit) {
            $batchSize = $limit === null ? $chunkSize : min($chunkSize, $limit - $imported);
            $posts = $this->postsQuery($connection, $slug)
                ->orderByDesc('post_date')->orderByDesc('ID')
                ->offset($offset)->limit($batchSize)->get();

            if ($posts->isEmpty()) {
                break;
            }

            $mapped = $this->mapBatch($connection, $posts);
            foreach ($posts as $post) {
                $data = $mapped[$post->ID] ?? null;
                if (! $data) {
                    continue;
                }

                BlogPost::updateOrCreate(['slug' => $data['slug']], $data);
                $imported++;
            }

            $offset += $posts->count();
            if ($slug !== '') {
                break;
            }
        }

        $this->ensureFeaturedPosts();
        $this->info("Imported or updated {$imported} blog post(s).");

        return self::SUCCESS;
    }

    private function findSourceConnection(string $slug = ''): ?string
    {
        $candidates = [];
        foreach (['mysql_external', 'mysql_wp_local'] as $name) {
            try {
                $query = DB::connection($name)->table('posts')->where('post_type', 'post')
                    ->where('post_status', 'publish')->where('post_password', '');
                if ($slug !== '') {
                    $query->where('post_name', $slug);
                }
                $count = $query->count();
                if ($count > 0) {
                    $candidates[$name] = $count;
                }
            } catch (Throwable) {
                // A WordPress connection may be intentionally unavailable in local/CI environments.
            }
        }

        if ($candidates === []) {
            return null;
        }

        arsort($candidates);

        return (string) array_key_first($candidates);
    }

    private function postsQuery(ConnectionInterface $connection, string $slug)
    {
        $query = $connection->table('posts')->select([
            'ID', 'post_date', 'post_content', 'post_title', 'post_excerpt', 'post_status',
            'post_name', 'post_type', 'post_password', 'guid',
        ])->where('post_type', 'post')->where('post_status', 'publish')->where('post_password', '');

        return $slug !== '' ? $query->where('post_name', $slug) : $query;
    }

    /** @return array<int, array<string, mixed>> */
    private function mapBatch(ConnectionInterface $connection, $posts): array
    {
        $postIds = $posts->pluck('ID')->all();
        $metadata = $connection->table('postmeta')->whereIn('post_id', $postIds)
            ->whereIn('meta_key', ['_thumbnail_id', 'horizontal_thumbnail', '_subtitle', 'subtitle', 'td_subtitle', '_td_post_subtitle', '_yoast_wpseo_title', '_yoast_wpseo_metadesc', 'rank_math_title', 'rank_math_description'])
            ->get(['post_id', 'meta_key', 'meta_value'])->groupBy('post_id');

        $thumbnailIds = $metadata->flatMap(fn ($rows) => $rows->whereIn('meta_key', ['_thumbnail_id', 'horizontal_thumbnail'])->pluck('meta_value'))
            ->filter(fn ($id) => ctype_digit((string) $id))->unique()->values()->all();
        $attachments = $thumbnailIds === [] ? collect() : $connection->table('posts')
            ->whereIn('ID', $thumbnailIds)->where('post_type', 'attachment')
            ->get(['ID', 'guid'])->keyBy('ID');
        $attachmentFiles = $thumbnailIds === [] ? collect() : $connection->table('postmeta')
            ->whereIn('post_id', $thumbnailIds)->where('meta_key', '_wp_attached_file')
            ->pluck('meta_value', 'post_id');

        $terms = $connection->table('term_relationships as relationships')
            ->join('term_taxonomy as taxonomy', 'taxonomy.term_taxonomy_id', '=', 'relationships.term_taxonomy_id')
            ->join('terms', 'terms.term_id', '=', 'taxonomy.term_id')
            ->whereIn('relationships.object_id', $postIds)
            ->whereIn('taxonomy.taxonomy', ['category', 'post_tag'])
            ->get(['relationships.object_id', 'taxonomy.taxonomy', 'terms.name'])
            ->groupBy('object_id');

        $mapped = [];
        foreach ($posts as $post) {
            $meta = $metadata->get($post->ID, collect())->keyBy('meta_key');
            $thumbnailId = $meta->get('_thumbnail_id')?->meta_value;
            $attachment = $thumbnailId ? $attachments->get($thumbnailId) : null;
            $image = $this->resolveImage($attachment?->guid, $attachmentFiles->get($thumbnailId), $post->post_content);
            $horizontalImage = $this->resolveImageMeta(
                $meta->get('horizontal_thumbnail')?->meta_value,
                $attachments,
                $attachmentFiles,
            );
            $relatedTerms = $terms->get($post->ID, collect());
            $categories = $relatedTerms->where('taxonomy', 'category')->pluck('name')->values();
            $tags = $relatedTerms->where('taxonomy', 'post_tag')->pluck('name')->values();
            $category = $this->normalizeCategory($categories->first());
            $content = $this->cleanContent($post->post_content ?? '');
            $title = trim(html_entity_decode(strip_tags((string) $post->post_title), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $slug = Str::slug($post->post_name ?: $title);
            if ($slug === '') {
                continue;
            }

            $excerpt = trim(strip_tags((string) $post->post_excerpt));
            if ($excerpt === '') {
                $excerpt = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($content)) ?? ''), 280);
            }
            $seoTitle = $meta->get('_yoast_wpseo_title')?->meta_value ?: $meta->get('rank_math_title')?->meta_value;
            $seoDescription = $meta->get('_yoast_wpseo_metadesc')?->meta_value ?: $meta->get('rank_math_description')?->meta_value;
            $subtitle = $meta->get('_subtitle')?->meta_value ?: $meta->get('subtitle')?->meta_value
                ?: $meta->get('td_subtitle')?->meta_value ?: $meta->get('_td_post_subtitle')?->meta_value;

            $mapped[$post->ID] = [
                'wordpress_post_id' => $post->ID,
                'source' => 'wordpress',
                'title' => $title ?: $slug,
                'slug' => $slug,
                'subtitle' => filled($subtitle) ? Str::limit(trim(strip_tags((string) $subtitle)), 255, '') : null,
                'category' => $category,
                'excerpt' => $excerpt,
                'content' => InspirationHtml::sanitize($content),
                'featured_image' => $image,
                'horizontal_thumbnail' => $horizontalImage,
                'gallery_images' => array_slice(InspirationHtml::imageUrls($content), 0, 20),
                'tags' => $tags->merge($categories->skip(1))->unique()->values()->all(),
                'author_name' => 'Covet House Editorial',
                'status' => 'published',
                'published_at' => $post->post_date ?: now(),
                'meta_title' => trim(strip_tags((string) $seoTitle)) ?: $title,
                'meta_description' => trim(strip_tags((string) $seoDescription)) ?: $excerpt,
            ];
        }

        return $mapped;
    }

    private function resolveImage(?string $guid, ?string $attachedFile, ?string $content): string
    {
        if (filled($attachedFile)) {
            return 'https://www.covethouse.eu/inspirations/wp-content/uploads/'.ltrim($attachedFile, '/');
        }

        if (filled($guid) && filter_var($guid, FILTER_VALIDATE_URL)) {
            return $guid;
        }

        $inline = InspirationHtml::imageUrls($content)[0] ?? null;
        if ($inline && (str_starts_with($inline, '/') || filter_var($inline, FILTER_VALIDATE_URL))) {
            return str_starts_with($inline, '/') ? 'https://www.covethouse.eu'. $inline : $inline;
        }

        return self::FALLBACK_IMAGE;
    }

    private function resolveImageMeta(?string $value, $attachments, $attachmentFiles): ?string
    {
        if (! filled($value)) {
            return null;
        }

        $value = trim($value);
        if (ctype_digit($value)) {
            $attachmentId = $value;
            $guid = $attachments->get($attachmentId)?->guid;
            if (filled($guid) && filter_var($guid, FILTER_VALIDATE_URL)) {
                return $guid;
            }

            $attachedFile = $attachmentFiles->get($attachmentId);
            if (filled($attachedFile)) {
                return 'https://www.covethouse.eu/blog/wp-content/uploads/'.ltrim($attachedFile, '/');
            }

            return null;
        }

        if (str_starts_with($value, '{')) {
            $image = json_decode($value, true);
            if (is_array($image)) {
                return $this->resolveImageMeta($image['url'] ?? $image['ID'] ?? $image['id'] ?? null, $attachments, $attachmentFiles);
            }
        }

        return filter_var($value, FILTER_VALIDATE_URL) ? $value : null;
    }

    private function cleanContent(string $content): string
    {
        $content = preg_replace('/\[(?:\/?)(?:vc_[a-z0-9_]+|wpb_[a-z0-9_]+|rev_slider|et_pb_[a-z0-9_]+)[^\]]*\]/i', '', $content) ?? $content;

        return preg_replace('/\[\/?(?:vc_row|vc_column|vc_column_text|vc_column_inner|vc_row_inner)\]/i', '', $content) ?? $content;
    }

    private function normalizeCategory(?string $category): string
    {
        $category = trim((string) $category);
        if ($category === '') {
            return 'Interior Design';
        }

        $known = [
            'interior design' => 'Interior Design', 'interior designers' => 'Interior Designers',
            'architecture' => 'Architecture', 'lifestyle' => 'Lifestyle', 'news & events' => 'News & Events',
            'living room' => 'Living Room', 'living rooms' => 'Living Room', 'dining room' => 'Dining Room',
            'dining rooms' => 'Dining Room', 'bedroom' => 'Bedroom', 'bathroom' => 'Bathroom',
            'home office' => 'Home Office', 'entryway' => 'Entryway', 'kids bedrooms' => 'Kids Bedrooms',
        ];

        return $known[mb_strtolower($category)] ?? Str::title($category);
    }

    private function ensureFeaturedPosts(): void
    {
        if (BlogPost::featured()->exists()) {
            return;
        }

        BlogPost::published()->whereNotNull('featured_image')->where('featured_image', '<>', '')
            ->latest('published_at')->limit(6)->get(['id'])->values()
            ->each(fn (BlogPost $post, int $index) => BlogPost::whereKey($post->id)->update([
                'is_featured' => true,
                'featured_order' => $index + 1,
            ]));
    }
}
