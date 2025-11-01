<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RegionController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

// Redirection automatique de /home vers /dashboard
Route::redirect('/home', '/dashboard');

Route::middleware('auth')->group(function () {
    // Routes Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/region/{id}', [DashboardController::class, 'region'])->name('dashboard.region');

    // Routes Articles
    Route::resource('articles', ArticleController::class);
    Route::post('/articles/{article}/mouvement', [ArticleController::class, 'mouvement'])->name('articles.mouvement');

    // Routes Régions
    Route::resource('regions', RegionController::class);

    // Routes spécifiques pour les régions
    Route::get('/regions/{region}/dashboard', [RegionController::class, 'show'])->name('regions.dashboard');
    Route::get('/regions/{region}/articles', [RegionController::class, 'articles'])->name('regions.articles');
    Route::get('/regions/{region}/statistics', [RegionController::class, 'statistics'])->name('regions.statistics');
    // Route show article (GET)
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/articles/export', [ArticleController::class, 'export'])->name('articles.export');
Route::get('/regions/{region}/articles/export', [ArticleController::class, 'exportRegion'])->name('articles.export.region');

// Route POST pour ajouter un mouvement à un article
Route::post('/articles/{article}/mouvement', [ArticleController::class, 'mouvement'])->name('articles.mouvement');
Route::get('/articles/export', [App\Http\Controllers\ArticleController::class, 'export'])->name('articles.export');

Route::get('/articles/{article}/export-pdf', [ArticleController::class, 'exportPdf'])->name('articles.export.pdf');

    // API Routes pour les données de graphiques (actualisation en temps réel)
    Route::get('/api/regions/{region}/chart-data', [RegionController::class, 'getChartData'])->name('api.regions.chart-data');
    Route::get('/api/regions/{region}/stats', [RegionController::class, 'getStats'])->name('api.regions.stats');
});
