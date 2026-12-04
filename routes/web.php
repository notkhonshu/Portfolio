<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/clear-cache/{key}', function (string $key) {
    abort_unless(config('app.clear_cache_key') && hash_equals(config('app.clear_cache_key'), $key), 404);

    Artisan::call('optimize:clear');

    return response('Cache cleared.', 200);
});

Route::get('/projects/{slug}', fn (string $slug) => redirect()->route('projects.show', $slug, 301))
    ->where('slug', '[a-z0-9-]+');

Route::controller(MainController::class)->group(function () {
    Route::get('/', 'index')->name('home');

    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');

    Route::get('/about-me', 'about')->name('about');

    Route::get('/{slug}', 'project')
        ->where('slug', '[a-z0-9-]+')
        ->name('projects.show');
});