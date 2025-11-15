<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClassificationController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Webhook routes (with optional signature validation)
Route::prefix('webhooks')->group(function () {
    Route::post('/classification', [WebhookController::class, 'handleClassification']);
    Route::get('/health', [WebhookController::class, 'health']);
});

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });

    // Document routes
    Route::prefix('documents')->group(function () {
        Route::get('/', [DocumentController::class, 'index']);
        Route::post('/upload', [DocumentController::class, 'upload']);
        Route::get('/statistics', [DocumentController::class, 'statistics']);
        Route::get('/{document}', [DocumentController::class, 'show']);
        Route::get('/{document}/download', [DocumentController::class, 'download']);
        Route::delete('/{document}', [DocumentController::class, 'destroy']);
    });

    // Task routes
    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index']);
        Route::get('/statistics', [TaskController::class, 'statistics']);
        Route::get('/{task}', [TaskController::class, 'show']);
        Route::post('/{task}/retry', [TaskController::class, 'retry']);
        Route::post('/{task}/cancel', [TaskController::class, 'cancel']);
    });

    // Classification routes
    Route::prefix('classifications')->group(function () {
        Route::get('/pending-review', [ClassificationController::class, 'pendingReview']);
        Route::get('/reviewed', [ClassificationController::class, 'reviewed']);
        Route::get('/statistics', [ClassificationController::class, 'statistics']);
        Route::get('/{classification}', [ClassificationController::class, 'show']);
        Route::post('/{classification}/review', [ClassificationController::class, 'review']);
        Route::post('/{classification}/fields/{field}/verify', [ClassificationController::class, 'verifyField']);
    });
});
