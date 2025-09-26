<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\postController;

Route::get('/', function () {
    return view('Home');
});

// Route::get('/posts', [postController::class, 'index'])->name('posts.index');
// Route::get('/posts/create', [postController::class, 'create'])->name('posts.create');
// Route::post('/posts', [postController::class, 'store'])->name('posts.store');
// Route::get('/posts/{id}', [postController::class, 'show'])->name('posts.show');
// Route::get('/posts/{id}/edit', [postController::class, 'edit'])->name('posts.edit');
// Route::put('/posts/{id}', [postController::class, 'update'])->name('posts.update');
// Route::delete('/posts/{id}', [postController::class, 'destroy'])->name('posts.destroy');

Route::resource('posts', postController::class);