<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LoginApiController;
use App\Http\Controllers\Api\LogoutApiController;
use App\Http\Controllers\Api\UserProfileApiController;
use App\Http\Controllers\Api\UserStatsApiController;
use App\Http\Controllers\Api\UserSettingsApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [LoginApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // Profile
    Route::get('/profile', [UserProfileApiController::class, 'show']);
    Route::put('/profile', [UserProfileApiController::class, 'update']);
    Route::put('/profile/password', [UserProfileApiController::class, 'updatePassword']);

    // Stats
    Route::get('/stats', [UserStatsApiController::class, 'index']);

    // Settings
    Route::get('/settings', [UserSettingsApiController::class, 'show']);
    Route::put('/settings', [UserSettingsApiController::class, 'update']);
    Route::post('/settings/reset', [UserSettingsApiController::class, 'reset']);
});

Route::post('/logout', [LogoutApiController::class, 'logout']);
