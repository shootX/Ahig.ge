<?php

use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\DeletionRequestController;
use App\Http\Controllers\IncidentReportController;
use App\Http\Controllers\PersonSearchController;
use App\Http\Controllers\VehicleSearchController;
use Illuminate\Support\Facades\Route;

Route::post('/register', RegisterController::class)->middleware('throttle:10,1');

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::post('/search/vehicle', [VehicleSearchController::class, 'search']);
    Route::post('/search/person', [PersonSearchController::class, 'search']);
    Route::post('/report/incident', [IncidentReportController::class, 'store']);
    Route::post('/deletion-requests', [DeletionRequestController::class, 'store']);
});
