<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserCollectionController;
use App\Http\Controllers\Api\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::get('media', [MediaController::class, 'index']);
Route::get('media/{media}', [MediaController::class, 'show']);


//protected routes
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    Route::prefix('users/{user}/collection')->group(function () {
        Route::get('/', [UserCollectionController::class, 'index']);
        Route::post('/', [UserCollectionController::class, 'store']);
        Route::delete('/{media}', [UserCollectionController::class, 'destroy']);
    });


    //creator studio
    Route::middleware('role:admin')->group(function () {
        Route::prefix('creator-studio')->group(function () {
            Route::apiResource('media', MediaController::class)->parameters([
                'media' => 'media',
            ]);
        });

        Route::get('users', [UserController::class, 'index']);
        Route::post('users', [UserController::class, 'store']);
    });
});
