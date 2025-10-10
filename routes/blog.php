<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\SectionController;

Route::group(['prefix' => 'blog'], function () {
    Route::group(['prefix' => 'posts'], function () {
        Route::get('/', [PostController::class, 'adminIndex'])->name('admin.posts');
        Route::get('/create', [PostController::class, 'create'])->name('posts.create');
        Route::get('/create-conclusion/{id}', [PostController::class, 'creteConclusion'])->name('posts.create_conclusion');
        Route::post('/', [PostController::class, 'store'])->name('posts.store');
        Route::get('/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::patch('/store-conclusion', [PostController::class, 'storeConclusion'])->name('posts.store_conclusion');
        Route::patch('/', [PostController::class, 'update'])->name('posts.update');
        Route::get('/{slug}', [PostController::class, 'adminShow'])->name('admin.posts.show');
        Route::delete('/{id}', [PostController::class, 'delete'])->name('posts.delete');

        Route::group(['prefix' => '/sections'], function () {
            Route::get('/{postId}', [SectionController::class, 'index'])->name('sections.index');
            Route::get('/create/{postId}', [SectionController::class, 'create'])->name('sections.create');
            Route::post('/', [SectionController::class, 'storeBatch'])->name('sections.store');
            Route::get('/{id}/edit', [SectionController::class, 'edit'])->name('sections.edit');
            Route::patch('/', [SectionController::class, 'update'])->name('sections.update');
            Route::delete('/{id}', [SectionController::class, 'delete'])->name('sections.delete');
        });
    });
});
