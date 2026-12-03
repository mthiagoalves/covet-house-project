<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Support\InspirationHtml;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BlogController extends Controller
{
    private const CARD_COLUMNS = ['id', 'title', 'slug', 'category', 'excerpt', 'featured_image', 'published_at'];
    private const FEATURED_COLUMNS = [...self::CARD_COLUMNS, 'horizontal_thumbnail'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
        ]);

        $published = BlogPost::published();
        $featuredPosts = (clone $published)->featured()
            ->orderBy('featured_order')->orderByDesc('published_at')->limit(12)->get(self::FEATURED_COLUMNS);

        if ($featuredPosts->count() < 12) {
            $fallbackPosts = (clone $published)
                ->whereNotIn('id', $featuredPosts->modelKeys())
                ->whereNotNull('featured_image')
                ->where('featured_image', '<>', '')
                ->latest('published_at')
                ->limit(12 - $featuredPosts->count())
                ->get(self::FEATURED_COLUMNS);

            $featuredPosts = $featuredPosts->concat($fallbackPosts)->values();
        }

        $latestArticles = (clone $published)->latest('published_at')->limit(12)->get(self::CARD_COLUMNS);
        $hasFilters = filled($filters['search'] ?? null) || filled($filters['category'] ?? null);
        $searchResults = $hasFilters
            ? (clone $published)->search($filters['search'] ?? null)->category($filters['category'] ?? null)
                ->latest('published_at')->paginate(12, self::CARD_COLUMNS)->withQueryString()
            : null;

        $categories = (clone $published)->whereNotNull('category')->where('category', '<>', '')
            ->distinct()->orderBy('category')->pluck('category');

        return Inertia::render('blog/Index', [
            'featuredPosts' => $featuredPosts,
            'latestArticles' => $latestArticles,
            'searchResults' => $searchResults,
            'categories' => $categories,
            'filters' => ['search' => $filters['search'] ?? '', 'category' => $filters['category'] ?? ''],
        ]);
    }

    public function show(string $slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();
        $post->content = InspirationHtml::sanitize($post->content);
        $post->gallery_images = collect($post->gallery_images ?? [])->filter(fn ($url) => is_string($url) && preg_match('/^(https?:\/\/|\/)/i', $url))->values()->all();

        $relatedPosts = BlogPost::published()->where('category', $post->category)->whereKeyNot($post->id)
            ->latest('published_at')->limit(3)->get(self::CARD_COLUMNS);

        return Inertia::render('blog/Show', ['post' => $post, 'relatedPosts' => $relatedPosts]);
    }
}
