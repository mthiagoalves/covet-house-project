<?php

use App\Http\Controllers\InspirationController;
use Illuminate\Support\Facades\Route;

Route::prefix('inspirations')->name('inspirations.')->controller(InspirationController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{slug}', 'show')->name('show');
});
