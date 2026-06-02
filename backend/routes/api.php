<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\VehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json([
        'message' => 'pong',
        'timestamp' => now()->toIso8601String(),
    ]);
});

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    Route::get('/ping-auth', function () {
        return response()->json([
            'message' => 'pong (autenticado)',
            'user' => request()->user()->only('id', 'name', 'email'),
        ]);
    });

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('vehicles', VehicleController::class);

    Route::apiResource('vehicles.expenses', ExpenseController::class)->scoped();

    Route::apiResource('vehicles.spare-parts', SparePartController::class)->scoped();
});
