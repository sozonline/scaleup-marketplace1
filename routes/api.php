<?php

use App\Http\Controllers\Api\V1\FranchiseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/franchises', [FranchiseController::class, 'index']);
    Route::get('/franchises/{id}', [FranchiseController::class, 'show']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', function (Request $request) {
            return $request->user();
        });
    });
});

