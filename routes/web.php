<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;


# User access to the home page ('/')
Route::get('/', [PostController::class, 'home'])->middleware('auth');

# middleware will find the name instead of url
Route::get('/posts', [PostController::class, 'index'])->middleware('auth');
Route::get('/posts/create', [PostController::class, 'create'])->middleware('auth');
Route::post('/posts', [PostController::class, 'store'])->middleware('auth');
Route::get('/posts/{post}', [PostController::class, 'show'])->middleware('auth')->can('show-post','post');
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])
        ->middleware('auth')
        ->can('update-post','post');

Route::patch('/posts/{post}', [PostController::class, 'update']);
Route::delete('/posts/{post}', [PostController::class, 'destroy']);

Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store']);
Route::post('/logout', [SessionController::class, 'destroy']);

Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/posts/{post}/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.delete')->middleware('auth');

Route::post('/posts/{post}/likes', [LikeController::class, 'store'])->name('likes.store');

