<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'subtitle', 'category', 'excerpt', 'content', 'featured_image', 'horizontal_thumbnail',
        'gallery_images', 'tags', 'author_name', 'is_featured', 'featured_order', 'status',
        'published_at', 'meta_title', 'meta_description', 'source', 'wordpress_post_id',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'tags' => 'array',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        return $query->when(filled($category), fn (Builder $builder) => $builder->where('category', $category));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! filled($term)) {
            return $query;
        }

        $like = '%'.addcslashes(trim($term), '%_\\').'%' ;

        return $query->where(fn (Builder $builder) => $builder
            ->where('title', 'like', $like)
            ->orWhere('subtitle', 'like', $like)
            ->orWhere('excerpt', 'like', $like));
    }
}
