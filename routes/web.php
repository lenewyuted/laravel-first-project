<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RelationDemoController;

Route::prefix('article')->name('article.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/create', [ArticleController::class, 'create'])->name('create');
    Route::post('/store', [ArticleController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [ArticleController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [ArticleController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [ArticleController::class, 'destroy'])->name('destroy');
});


Route::prefix('relation')->name('relation.')->group(function () {
    Route::get('/one-to-one', [RelationDemoController::class, 'oneToOne'])->name('one-to-one');
    Route::get('/one-to-many', [RelationDemoController::class, 'oneToMany'])->name('one-to-many');
});

// Route::get('/article', [ArticleController::class, 'index'])->name('article.index');
// Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
