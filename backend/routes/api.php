<?php

use App\Http\Controllers\Admin\ShopController;
use App\Http\Controllers\CommitController;
use App\Http\Controllers\PendingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StateController;
use App\Http\Middleware\OwnerAuth;
use App\Http\Middleware\TokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware(TokenAuth::class)->group(function () {
    Route::get('/state', [StateController::class, 'index']);
    Route::post('/commit', [CommitController::class, 'store']);
    Route::post('/pending', [PendingController::class, 'store']);
    Route::get('/report', [ReportController::class, 'index']);
});

Route::middleware(OwnerAuth::class)->prefix('admin')->group(function () {
    Route::get('/shops', [ShopController::class, 'index']);
    Route::post('/shops', [ShopController::class, 'store']);
    Route::post('/shops/{shop}/reset-token', [ShopController::class, 'resetToken']);
    Route::delete('/shops/{shop}', [ShopController::class, 'destroy']);
});
