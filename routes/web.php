<?php

declare(strict_types=1);

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'home'])->name('home');

Route::prefix('proyectos')->name('projects.')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->name('index');
    Route::get('/{slug}', [ProjectController::class, 'show'])->name('show');
});

Route::post('/contacto', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::view('/privacidad', 'legal.privacy')->name('privacy');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
