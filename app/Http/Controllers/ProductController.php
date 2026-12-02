<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Repositories\CategoryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use App\Repositories\ProductRepository;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepository $productRepository,
        private CategoryRepository $categoryRepository,
    ) {}

    /**
     * FUNÇÃO DE APOIO (DRY)
     * Centraliza a busca de produtos relacionados para deixar os métodos limpos.
     */
    private function getRelatedProducts()
    {
        return $this->productRepository->getBestSellersFormatted();
    }

    private function getGalleryData($categorySlug, $productSlug, $finishes)
    {
        $productPath = public_path("images/products/{$categorySlug}/{$productSlug}/details-slide/");
        $baseUrl = "/images/products/{$categorySlug}/{$productSlug}/details-slide/";

        $files = Cache::remember(
            "product-gallery-files:{$categorySlug}:{$productSlug}",
            now()->addMinutes(15),
            fn () => File::isDirectory($productPath)
                ? array_map(fn ($file) => $file->getFilename(), File::files($productPath))
                : []
        );

        $standardImages = array_values(array_filter($files, function ($filename) use ($productSlug) {
            return preg_match("/^{$productSlug}-\d+\.(jpg|jpeg|png|webp)$/i", $filename);
        }));
        usort($standardImages, 'strnatcmp');
        $standardImageCount = count($standardImages);

        $galleryUrls = []; // Array que vai para o Vue

        // 2. SE NÃO TIVER ACABAMENTOS: Retorna a contagem padrão e encerra a função
        if (empty($finishes) || (is_object($finishes) && $finishes->isEmpty())) {

            if ($standardImageCount > 0) {
                // Preenche com as imagens encontradas (já com a extensão correta)
                foreach ($standardImages as $filename) {
                    $galleryUrls[] = $baseUrl . $filename;
                }
            } else {
                // Fallback de segurança caso a pasta do produto esteja vazia
                $galleryUrls[] = $baseUrl . "{$productSlug}-1.webp";
                $standardImageCount = 1;
            }

            return [
                'image_count'  => $standardImageCount,
                'finishes'     => null,
                'gallery_urls' => $galleryUrls // <--- Novo dado para o Front
            ];
        }

        // 3. SE TIVER ACABAMENTOS: Processa as abas
        $processedFinishes = [];
        $currentSlideIndex = 0;

        foreach ($finishes as $finish) {
            $count = 0;
            $finishImages = [];

            if (!empty($files)) {
                $finishImages = array_values(array_filter($files, function ($filename) use ($productSlug, $finish) {
                    return preg_match("/^{$productSlug}-{$finish['slug']}-\d+\.(jpg|jpeg|png|webp)$/i", $filename);
                }));

                // Ordenação Natural para os acabamentos também
                usort($finishImages, 'strnatcmp');

                $count = count($finishImages);
            }

            if ($count > 0) {
                $processedFinishes[] = [
                    'name'        => $finish['name'],
                    'slug'        => $finish['slug'],
                    'image_count' => $count,
                    'slide_index' => $currentSlideIndex,
                ];

                // Adiciona as URLs exatas deste acabamento na fila do slider
                foreach ($finishImages as $filename) {
                    $galleryUrls[] = $baseUrl . $filename;
                }

                $currentSlideIndex += $count;
            }
        }

        // Fallback final: se tiver acabamento mas as fotos não subiram
        if (empty($galleryUrls)) {
            $galleryUrls[] = $baseUrl . "{$productSlug}-1.webp";
        }

        return [
            'finishes'     => $processedFinishes,
            'gallery_urls' => $galleryUrls // <--- Novo dado para o Front
        ];
    }

    public function search(Request $request)
    {
        $validated = $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']]);
        $term = addcslashes(trim($validated['q']), '%_\\');

        $products = Product::query()
            ->select(['id', 'brand_id', 'name', 'slug'])
            ->with('brand:id,name,slug')
            ->where(fn ($query) => $query
                ->where('name', 'like', "%{$term}%")
                ->orWhere('slug', 'like', "%{$term}%"))
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'brand' => $product->brand?->name,
                'image' => "/images/products/thumbnails/{$product->slug}-luxury-piece.webp",
                'url' => "/products/{$product->slug}",
            ]);

        return response()->json(['data' => $products]);
    }


    /**
     * Mostra 'All Products'
     * Rota: /all-products
     */
    public function allProducts(Request $request)
    {
        $allProducts = $this->productRepository->getAllFormatted($request->boolean('in_stock'));

        return Inertia::render('products/Index', [
            'pageTitle' => 'All Products',
            'productGroups' => $allProducts,
        ]);
    }

    /**
     * Mostra 'New Products'
     * Rota: /new-products
     */
    public function newProducts()
    {
        $allNewProducts = $this->productRepository->getNewProductsFormatted();

        return Inertia::render('products/Index', [
            'pageTitle' => 'New Products',
            'productGroups' => $allNewProducts,
        ]);
    }

    /**
     * Mostra produtos por Categoria
     * Rota: /category/{slug}
     */

    public function category($slug)
    {
        $category = $this->categoryRepository->findBySlug($slug);

        return Inertia::render('products/Index', [
            'pageTitle' => $category->name,
            'category'  => [
                'name'        => $category->name,
                'slug'        => $category->slug,
                'description' => 'Explore our curated selection of ' . strtolower($category->name),
            ],
            'productGroups' => $this->productRepository->getGroupedBySubcategory($slug),
        ]);
    }

    public function show($slug)
    {
        $product = $this->productRepository->findBySlugFormatted($slug);

        $product['finishes'] = $this->getGalleryData($product['category']['slug'], $product['slug'], $product['finishes']);

        return Inertia::render('products/Show', [
            'product' => $product,
            'bestSellersProducts' => $this->getRelatedProducts(),
        ]);
    }
}
