<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
Route::post('/post/store', [PostController::class, 'store'])->name('post.store');
Route::get('/dashboard/index', [PostController::class, 'index'])->name('dashboard');
Route::get('/post/{id}/edit', [PostController::class, 'edit'])->name('post.edit');

Route::post('/post/{id}/update', [PostController::class, 'update'])->name('post.update');

Route::get('/post/{id}/delete', [PostController::class, 'destroy'])->name('post.delete');

// Frontend Routes

Route::get('front/index', [FrontController::class, 'index']);
