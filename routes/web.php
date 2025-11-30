<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\LikeController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});


Route::resource('posts', PostController::class);

Route::post('/posts/{post}/like', [LikeController::class, 'store'])
    ->name('posts.like');

Route::middleware(['auth', 'can:isAdmin'])->group(function () {
    Route::get('/admin/posts', [PostController::class, 'adminIndex'])
        ->name('admin.posts.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('posts.index');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
