<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Auth\SocialAuthController;
use App\Http\Controllers\Api\Auth\AuthenticatedSessionController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/sanctum/csrf-cookie', function (Request $request) {
//     return response()->json([
//         'csrf_token' => csrf_token()
//     ]);
// });

Route::prefix('auth')->group(function () {
    Route::get('/google', [SocialAuthController::class, 'redirectToGoogle']);
    Route::get('/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);

    Route::post('/register', [AuthenticatedSessionController::class, 'register']);
    Route::post('/login', [AuthenticatedSessionController::class, 'login']);

    Route::post('/forgot-password', [AuthenticatedSessionController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthenticatedSessionController::class, 'resetPassword']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [AuthenticatedSessionController::class, 'user']);
        Route::post('/logout', [AuthenticatedSessionController::class, 'logout']);
    });
});
