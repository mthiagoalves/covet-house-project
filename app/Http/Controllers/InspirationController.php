<?php

namespace App\Http\Controllers;

use App\Models\Inspiration;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Support\InspirationHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class InspirationController extends Controller
{

    public function __construct(
        private ProductRepository $productRepository
    ) {}

    /**
     * FUNÇÃO DE APOIO (DRY)
     * Centraliza a busca de produtos relacionados para deixar os métodos limpos.
     */
    private function getRelatedProducts()
    {
        return $this->productRepository->getBestSellersFormatted();
    }

    private const ARTICLE_COLUMNS = [
        'id',
        'title',
        'subtitle',
        'slug',
        'category',
        'excerpt',
        'featured_image',
        'author_name',
        'is_featured',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    private const ARTICLE_COLUMNS_SELECTED = [
        'id',
        'title',
        'subtitle',
        'slug',
        'category',
        'excerpt',
        'featured_image',
        'author_name',
        'published_at',
    ];


    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:120'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $articleQuery = Inspiration::published()
            ->category($filters['category'] ?? null)
            ->search($filters['search'] ?? null)
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        return Inertia::render('Inspirations/Index', [
            'articles' => fn () => $articleQuery->paginate(20, self::ARTICLE_COLUMNS_SELECTED)->withQueryString(),
            'featuredArticle' => fn () => Inspiration::published()
                ->featured()
                ->orderByDesc('published_at')
                ->first(self::ARTICLE_COLUMNS_SELECTED),
            'categories' => fn () => Cache::remember('inspirations:index:categories', now()->addMinutes(10), fn () => Inspiration::published()
                ->select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')),
            'filters' => [
                'category' => $filters['category'] ?? null,
                'search' => $filters['search'] ?? '',
            ],
            'relatedProducts' => fn () => Cache::remember('inspirations:index:best-sellers', now()->addMinutes(10), fn () => $this->getRelatedProducts()),
        ]);
    }

    public function show(string $slug): Response
    {
        $article = Inspiration::published()->where('slug', $slug)->firstOrFail();
        $article->content = InspirationHtml::sanitize($article->content);
        $article->featured_image = $this->safeEditorialImage($article->featured_image)
            ? $article->featured_image
            : '/images/homepage/category-grid/living-rooms.webp';
        $article->gallery_images = collect($article->gallery_images ?? [])
            ->filter(fn($image) => $this->safeEditorialImage($image))
            ->values()
            ->all();
        $article->content_blocks = collect($article->content_blocks ?? [])
            ->filter(fn($block) => is_array($block))
            ->map(function (array $block) {
                if (isset($block['body']) && is_string($block['body'])) {
                    $block['body'] = InspirationHtml::sanitize($block['body']);
                } elseif (isset($block['body'])) {
                    unset($block['body']);
                }
                if (isset($block['image']) && ! $this->safeEditorialImage($block['image'])) {
                    unset($block['image']);
                }

                return $block;
            })->values()->all();

        $previousInspiration = Inspiration::published()
            ->where(function ($query) use ($article) {
                $query->where('published_at', '<', $article->published_at)
                    ->orWhere(function ($query) use ($article) {
                        $query->where('published_at', $article->published_at)
                            ->where('id', '<', $article->id);
                    });
            })
            ->orderByDesc('published_at')->orderByDesc('id')
            ->first(self::ARTICLE_COLUMNS);
        $nextInspiration = Inspiration::published()
            ->where(function ($query) use ($article) {
                $query->where('published_at', '>', $article->published_at)
                    ->orWhere(function ($query) use ($article) {
                        $query->where('published_at', $article->published_at)
                            ->where('id', '>', $article->id);
                    });
            })
            ->orderBy('published_at')->orderBy('id')
            ->first(self::ARTICLE_COLUMNS);

        $relatedArticles = Inspiration::published()
            ->where('category', $article->category)
            ->whereKeyNot($article->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get([...self::ARTICLE_COLUMNS, 'subtitle']);

        $productColumns = ['id', 'brand_id', 'category_id', 'name', 'slug'];
        $productQuery = fn() => Product::query()
            ->with(['brand:id,name,slug', 'category:id,name,slug'])
            ->select($productColumns);
        $requestedSlugs = collect($article->featured_product_slugs ?? [])
            ->filter(fn($productSlug) => is_string($productSlug) && $productSlug !== '')
            ->values();
        $shopProducts = $requestedSlugs->isNotEmpty()
            ? $productQuery()->whereIn('slug', $requestedSlugs)->get()
            : collect();
        $shopProducts = $shopProducts
            ->sortBy(fn(Product $product) => $requestedSlugs->search($product->slug))
            ->take(4)
            ->values();

        if ($shopProducts->count() < 3) {
            $fallbackProducts = $productQuery()
                ->when($shopProducts->isNotEmpty(), fn($query) => $query->whereNotIn('id', $shopProducts->pluck('id')->all()))
                ->orderBy('name')
                ->limit(4 - $shopProducts->count())
                ->get();
            $shopProducts = $shopProducts->concat($fallbackProducts)->take(4)->values();
        }

        $shopProductIds = $shopProducts->pluck('id')->all();
        $showcaseProducts = $productQuery()
            ->when($shopProductIds !== [], fn($query) => $query->whereNotIn('id', $shopProductIds))
            ->orderBy('name')
            ->limit(6)
            ->get();

        if ($showcaseProducts->count() < 6) {
            $excludedProductIds = [...$shopProductIds, ...$showcaseProducts->pluck('id')->all()];
            $showcaseProducts = $showcaseProducts->concat(
                $productQuery()->whereNotIn('id', $excludedProductIds)
                    ->orderBy('name')->limit(6 - $showcaseProducts->count())->get()
            )->take(6)->values();
        }

        return Inertia::render('Inspirations/Show', [
            'article' => $article,
            'relatedInspirations' => $relatedArticles,
            'previousInspiration' => $previousInspiration,
            'nextInspiration' => $nextInspiration,
            'shopTheLookProducts' => $shopProducts->map(fn(Product $product) => $this->formatEditorialProduct($product))->values(),
            'showcaseProducts' => $showcaseProducts->map(fn(Product $product) => $this->formatEditorialProduct($product))->values(),
            'productCategories' => Cache::remember('inspirations:product-categories', now()->addMinutes(10), fn () => Category::query()->select('id', 'name', 'slug')->orderBy('name')->get()),
        ]);
    }

    private function formatEditorialProduct(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'image' => "/images/products/thumbnails/{$product->slug}-luxury-piece.webp",
            'brand' => ['name' => $product->brand?->name ?? '', 'slug' => $product->brand?->slug ?? ''],
            'category' => ['name' => $product->category?->name ?? '', 'slug' => $product->category?->slug ?? ''],
        ];
    }

    private function safeEditorialImage(mixed $image): bool
    {
        if (! is_string($image) || trim($image) === '') {
            return false;
        }

        $image = trim($image);
        if (str_starts_with($image, '/')) {
            return ! str_starts_with($image, '//');
        }

        return in_array(strtolower((string) parse_url($image, PHP_URL_SCHEME)), ['http', 'https'], true)
            && filter_var($image, FILTER_VALIDATE_URL) !== false;
    }
}
