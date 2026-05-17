<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/me', [AuthController::class, 'getUser'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('books', BookController::class)->except('index', 'show');
});

Route::apiResource('books', BookController::class)->only('index', 'show');


Route::apiResource('books.reviews', ReviewController::class)->only('index');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('books.reviews', ReviewController::class)->only('store', 'destroy');
});


Route::get('/users/{id}', [UserController::class, 'profile']);
Route::get('users/{id}/reviews', [UserController::class, 'userReviews']);

