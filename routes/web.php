<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ArticleTagController;
use App\Http\Controllers\ArticleDetailController;
use App\Http\Controllers\RelationDemoController;

Route::prefix('article')->name('article.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/create', [ArticleController::class, 'create'])->name('create');
    Route::post('/store', [ArticleController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ArticleController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [ArticleController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ArticleController::class, 'destroy'])->name('destroy');
});

Route::prefix('article-tag')->name('article-tag.')->group(function () {
    Route::get('/', [ArticleTagController::class, 'index'])->name('index');
    Route::get('/create', [ArticleTagController::class, 'create'])->name('create');
    Route::post('/store', [ArticleTagController::class, 'store'])->name('store');
    Route::get('/show/{id}', [ArticleTagController::class, 'show'])->name('show');
    Route::get('/edit/{id}', [ArticleTagController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [ArticleTagController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ArticleTagController::class, 'destroy'])->name('destroy');

    Route::get('/tags', [ArticleTagController::class, 'tags'])->name('tags');
    Route::post('/tags', [ArticleTagController::class, 'storeTag'])->name('tags.store');
    Route::delete('/tags/{id}', [ArticleTagController::class, 'destroyTag'])->name('tags.destroy');
});

Route::prefix('relation')->name('relation.')->group(function () {
    Route::get('/one-to-one', [RelationDemoController::class, 'oneToOne'])->name('one-to-one');
    Route::get('/one-to-many', [RelationDemoController::class, 'oneToMany'])->name('one-to-many');
});


Route::prefix('article-detail')->name('article-detail.')->group(function () {
    Route::get('/', [ArticleDetailController::class, 'index'])->name('index');
    Route::get('/create', [ArticleDetailController::class, 'create'])->name('create');
    Route::post('/store', [ArticleDetailController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ArticleDetailController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [ArticleDetailController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ArticleDetailController::class, 'destroy'])->name('destroy');
});

// Route::get('/article', [ArticleController::class, 'index'])->name('article.index');
// Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
