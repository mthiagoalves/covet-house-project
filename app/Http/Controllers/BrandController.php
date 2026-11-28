<?php

namespace App\Http\Controllers;

use App\Repositories\BrandRepository;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class BrandController extends Controller
{

    public function __construct(
        private BrandRepository $brandRepository, private ProductRepository $productRepository
    ) {}

     /**
     * FUNÇÃO DE APOIO (DRY)
     * Centraliza a busca de produtos relacionados para deixar os métodos limpos.
     */
    private function getRelatedProducts()
    {
        return $this->productRepository->getBestSellersFormatted();
    }

    /**
     * Helper para injetar a contagem de imagens em cada marca
     */
    private function processBrandsWithImages($brands)
    {
        return array_map(function ($brand) {
            $slug = $brand['slug'];
            $imageCount = $this->countImagesOfTheBrand($slug);

            // Fallback: Se não tiver imagens na pasta, definimos 1 para não quebrar (ou usamos placeholder no front)
            $brand['image_count'] = $imageCount > 0 ? $imageCount : 0;

            return $brand;
        }, $brands);
    }

    /**
     * Helper para injetar a contagem de imagens da marca individual
     */
    private function countImagesOfTheBrand($slug)
    {
        return Cache::remember("brand-image-count:{$slug}", now()->addHour(), function () use ($slug) {
            $path = public_path("images/brands/slider-ambiences/{$slug}");

            if (! File::isDirectory($path)) {
                return 0;
            }

            return collect(File::files($path))
                ->filter(fn ($file) => preg_match('/^ambience-\d+\.(jpg|jpeg|png|webp)$/i', $file->getFilename()))
                ->count();
        });
    }

    /**
     * Página Principal de Marcas (/brands)
     * Lista todas as marcas.
     */
    public function index()
    {
        $brands = $this->brandRepository->getAllForIndex();

        $brandsWithImages = $this->processBrandsWithImages($brands->toArray());

        return Inertia::render('brands/Index', [
            'pageTitle' => 'Our Brands',
            'brands' => $brandsWithImages,
            'hero' => [
                'imageUrl' => '/images/banners/brands-hero.webp',
                'title' => 'THE <b>COVET HOUSE</b> BRANDS<br/>A CURATED SELECTION OF LUXURY DESIGN',
                'altText' => 'Covet House Brands'
            ]
        ]);
    }

    /**
     * Página de Marca Individual (/brands/{slug})
     * Mostra detalhes de uma marca específica.
     */
    public function show($slug)
    {
        $brand = $this->brandRepository->findBySlug($slug);

        if (!$brand) {
            abort(404);
        }

        $countBrandImages = $this->countImagesOfTheBrand($slug);

        $heroData = [
            'videoUrlBase' => "/videos/brands/{$slug}",
            'title' => $brand['name'],
            'subtitle' => $brand['subtitle'] ?? 'LUXURY FURNITURE',
        ];

        $productsToShow = $this->brandRepository->getProductsForBrandPage($brand->id);

        return Inertia::render('brands/Show', [
            'brand' => $brand,
            'hero' => $heroData,
            'count_images' => $countBrandImages,
            'relatedProducts' => $productsToShow,

        ]);
    }
}
