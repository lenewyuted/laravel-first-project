<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::prefix('article')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('article.index');
    Route::get('/create', [ArticleController::class, 'create'])->name('article.create');
    Route::post('/store', [ArticleController::class, 'store'])->name('article.store');
    Route::get('/edit/{id}', [ArticleController::class, 'edit'])->name('article.edit');
    Route::put('update/{id}', [ArticleController::class, 'update'])->name('article.update');
    Route::delete('destroy/{id}', [ArticleController::class, 'destroy'])->name('article.destroy');
});

// Route::get('/article', [ArticleController::class, 'index'])->name('article.index');
// Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
