<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ListingController;
use App\Http\Controllers\Api\SwapRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/listings', [ListingController::class, 'index']);
Route::get('/listings/{id}', [ListingController::class, 'show']);

// Protected routes (require Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/listings', [ListingController::class, 'store']);
    Route::delete('/listings/{id}', [ListingController::class, 'destroy']);

    Route::get('/swap-requests', [SwapRequestController::class, 'index']);
    Route::post('/swap-requests', [SwapRequestController::class, 'store']);
    Route::put('/swap-requests/{id}', [SwapRequestController::class, 'update']);
});