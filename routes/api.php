<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InfrastructureController;
use App\Http\Controllers\Api\UserLifecycleController;

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('v1')->group(function () {
        // Infrastructure endpoints
        Route::get('/infrastructure', [InfrastructureController::class, 'index']);
        Route::post('/infrastructure', [InfrastructureController::class, 'store']);
        Route::get('/infrastructure/{item}', [InfrastructureController::class, 'show']);
        
        Route::post('/infrastructure/{item}/inspect', [InfrastructureController::class, 'inspect']);
        Route::post('/infrastructure/{item}/request-repair', [InfrastructureController::class, 'requestRepair']);
        Route::post('/infrastructure/{item}/change-status', [InfrastructureController::class, 'changeStatus']);
        
        Route::post('/maintenance/{log}/approve', [InfrastructureController::class, 'approveMaintenance']);
        
        Route::get('/infrastructure/summary', [InfrastructureController::class, 'summary']);
        
        // User lifecycle endpoints
        Route::prefix('users')->group(function () {
            Route::get('/{user}', [UserLifecycleController::class, 'show']);
            Route::post('/{user}/status', [UserLifecycleController::class, 'changeStatus']);
            Route::post('/{user}/retire', [UserLifecycleController::class, 'initiateRetirement']);
            Route::post('/{user}/report-death', [UserLifecycleController::class, 'reportDeath']);
            Route::post('/{user}/transfer', [UserLifecycleController::class, 'initiateTransfer']);
            Route::post('/{user}/approve-transfer', [UserLifecycleController::class, 'approveTransfer']);
            Route::post('/{user}/graduate', [UserLifecycleController::class, 'markGraduated']);
            Route::post('/evidence/{evidence}/verify', [UserLifecycleController::class, 'verifyEvidence']);
        });
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
