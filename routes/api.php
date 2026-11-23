<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Portfolio
Route::middleware('throttle:portfolio-api')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/projects', [ProjectController::class, 'index']);

    Route::get('/projects/{project:slug}', [ProjectController::class, 'show']);
});
