<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PlantController;
use App\Http\Controllers\API\DailyNoteController;
use App\Http\Controllers\API\PlantLogController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\TagController;

Route::prefix('v1')->group(function () {

    // Publik
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Terkunci
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', fn(\Illuminate\Http\Request $r) => $r->user());
        Route::post('/user/storage', [UserController::class, 'updateFolder']);

        Route::apiResource('plants', PlantController::class);
        Route::apiResource('notes', DailyNoteController::class);
        Route::apiResource('logs', PlantLogController::class)->only(['index', 'store']);

        Route::post('/ai/analyze', [PlantController::class, 'analyzeWithAI']);
        Route::post('/ai/chat', [PlantController::class, 'chatWithAI']);
        Route::get('/tags', [TagController::class, 'index']);
        Route::post('/tags', [TagController::class, 'store']);
        Route::delete('/tags/{id}', [TagController::class, 'destroy']);
    });
});
