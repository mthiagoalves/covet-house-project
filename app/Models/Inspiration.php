<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inspiration extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'source',
        'wordpress_post_id',
        'title',
        'subtitle',
        'slug',
        'category',
        'excerpt',
        'content',
        'content_blocks',
        'featured_product_slugs',
        'featured_image',
        'gallery_images',
        'tags',
        'author_name',
        'is_featured',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'content_blocks' => 'array',
            'featured_product_slugs' => 'array',
            'tags' => 'array',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        return $query->when(filled($category), fn (Builder $builder) => $builder->where(function (Builder $builder) use ($category) {
            $builder->where('category', $category)
                ->orWhere('category', 'like', $category.', %')
                ->orWhere('category', 'like', '%, '.$category.', %')
                ->orWhere('category', 'like', '%, '.$category);
        }));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! filled($term)) {
            return $query;
        }

        $pattern = '%'.addcslashes(trim($term), '%_\\').'%';

        return $query->where(function (Builder $builder) use ($pattern) {
            $builder->where('title', 'like', $pattern)
                ->orWhere('subtitle', 'like', $pattern)
                ->orWhere('excerpt', 'like', $pattern);
        });
    }
}
