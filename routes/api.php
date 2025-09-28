<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ListingController;
use App\Http\Controllers\API\RequestController;
use App\Http\Controllers\API\ReviewController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ListingController as AdminListingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/listings/approved', [ListingController::class, 'approved']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('listings', ListingController::class);
    Route::apiResource('requests', RequestController::class);

    Route::post('reviews', [ReviewController::class, 'store']);
});



Route::prefix('admin')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::apiResource('categories', AdminCategoryController::class);
        Route::apiResource('listings', AdminListingController::class);
        Route::apiResource('users', AdminUserController::class);

        Route::post('listings/{listing}/approve', [AdminListingController::class, 'approve']);
        Route::post('listings/{listing}/reject', [AdminListingController::class, 'reject']);
    });
