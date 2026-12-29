<?php

use App\Http\Controllers\App\AlbumController;
use App\Http\Controllers\App\CategoryController;
use App\Models\Album;
use App\Models\Category;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard', [
            'albumCount' => Album::count(),
            'categoryCount' => Category::count(),
            'artistCount' => Album::distinct()->count('artist'),
            'recentAlbums' => Album::orderByDesc('id')->limit(5)->get(['id', 'title', 'artist']),
        ]);
    })->name('dashboard');

    Route::resource('albums', AlbumController::class);
    Route::resource('categories', CategoryController::class);
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
