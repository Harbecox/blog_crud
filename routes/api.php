<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::resource('users', UserController::class);
Route::get('users/{user}/posts', [UserController::class, 'posts']);
Route::get('users/{user}/comments', [UserController::class, 'comments']);
Route::resource('posts', PostController::class);
Route::get('posts/{post}/comments', [PostController::class, 'comments']);
Route::resource('comments', CommentController::class);
