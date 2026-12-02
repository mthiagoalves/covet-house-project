<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CatalogueAndEbooksController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\ShowroomController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

Route::get('/all-products', [ProductController::class, 'allProducts'])->name('products.index');

Route::get('/new-products', [ProductController::class, 'newProducts'])->name('products.new');

Route::get('/products/search', [ProductController::class, 'search'])->middleware('throttle:60,1')->name('products.search');

Route::get('/category/{slug}', [ProductController::class, 'category'])->name('products.category');

Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');

Route::get('/interior-design-service', [PageController::class, 'interiorDesignService'])->name('interior-design-service');

Route::get('/customer-service', [PageController::class, 'customerService'])->name('customer-service');

Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');

Route::prefix('brands')->name('brands.')->group(function () {

    Route::get('/', [BrandController::class, 'index'])->name('index');

    Route::get('/{slug}', [BrandController::class, 'show'])->name('show');
});

Route::prefix('showrooms')->name('showrooms.')->group(function () {

    Route::get('/', [ShowroomController::class, 'index'])->name('index');

    Route::get('/{slug}', [ShowroomController::class, 'show'])->name('show');
});

Route::prefix('catalogues-and-ebooks')->name('catalogues-and-ebooks.')->group(function () {

    Route::get('/', [CatalogueAndEbooksController::class, 'index'])->name('index');

    Route::get('/{slug}', [CatalogueAndEbooksController::class, 'show'])->name('show');
});

Route::prefix('projects-houses')->name('projects-houses.')->group(function () {

    Route::get('/', [ProjectsController::class, 'index'])->name('index');

    Route::get('/{slug}', [ProjectsController::class, 'show'])->name('show');
});

Route::prefix('blog')->name('blog.')->controller(BlogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{slug}', 'show')->name('show');
});

Route::get('/thank-you-page', function () {
    return Inertia::render('ThankYou');
})->name('thank-you-page');

Route::prefix('downloads')->name('downloads.')->group(function () {
    Route::post('/general-download', [FormController::class, 'generalDownload'])
        ->middleware('throttle:5,1')
        ->name('general');
});

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__ . '/settings.php';
require __DIR__ . '/inspirations.php';
