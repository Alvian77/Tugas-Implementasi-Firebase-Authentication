<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NewsApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CommentApiController;

// Public routes
Route::get('/news', [NewsApiController::class, 'index']);
Route::get('/news/{id}', [NewsApiController::class, 'show']);
Route::get('/news/category/{category}', [NewsApiController::class, 'byCategory']);

// Auth routes
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

// Protected routes - require Firebase authentication
Route::middleware('firebase.auth')->group(function () {
    Route::post('/news/{id}/comments', [CommentApiController::class, 'store']);
    Route::delete('/comments/{id}', [CommentApiController::class, 'destroy']);
});
