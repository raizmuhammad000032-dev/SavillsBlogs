<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/post/singlepost/{id}', [PostController::class, 'single'])->name('post.single');
Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
Route::post('/post/store', [PostController::class, 'store'])->name('post.store');
Route::get('/dashboard/index', [PostController::class, 'index'])->name('dashboard');
Route::get('/post/{id}/edit', [PostController::class, 'edit'])->name('post.edit');

Route::put('post/update/{id}', [PostController::class, 'update'])->name('post.update');

Route::get('/post/{id}/delete', [PostController::class, 'destroy'])->name('post.delete');

// Frontend Routes

Route::get('front/index', [FrontController::class, 'index']);
// Route::get('/trash', [PostController::class, 'trash'])->name('post.trash');

// Route::get('/post/delete/{id}', [PostController::class, 'destroy'])->name('post.delete');

// Route::get('/post/restore/{id}', [PostController::class, 'restore'])->name('post.restore');

// Route::get('/post/force-delete/{id}', [PostController::class, 'forceDelete'])->name('post.force.delete');
