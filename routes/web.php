<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\IndexController::class, 'index']);
Route::get('/about', [App\Http\Controllers\IndexController::class, 'about']);
Route::get('/contact', [App\Http\Controllers\IndexController::class, 'contact']);
Route::get('/job', [App\Http\Controllers\JobController::class, 'index']);

Route::get('/blog', [App\Http\Controllers\PostController::class, 'index']);
Route::get('/blog/create', [App\Http\Controllers\PostController::class, 'create']);
Route::get('/blog/delete', [App\Http\Controllers\PostController::class, 'delete']);
Route::get('/blog/{id}', [App\Http\Controllers\PostController::class, 'show']); 

Route::get('/comments', [App\Http\Controllers\CommentController::class, 'index']);
Route::get('/comments/create', [App\Http\Controllers\CommentController::class, 'create']);

Route::get('/tags', [App\Http\Controllers\TagController::class, 'index']);
Route::get('/tags/create', [App\Http\Controllers\TagController::class, 'create']);
Route::get('/tags/test-m2m', [App\Http\Controllers\TagController::class, 'testManyToMany']);