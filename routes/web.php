<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::prefix('article')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('article.index');
    Route::get('/create', [ArticleController::class, 'create'])->name('article.create');
    Route::get('/edit/{id}', [ArticleController::class, 'edit'])->name('article.edit');
});

// Route::get('/article', [ArticleController::class, 'index'])->name('article.index');
// Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
