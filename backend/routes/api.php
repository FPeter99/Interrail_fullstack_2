<?php

use App\Http\Controllers\AgeCategoriesController;
use App\Http\Controllers\PassDurationsController;
use App\Http\Controllers\PassesController;
use App\Http\Controllers\TerritoriesController;
use Illuminate\Support\Facades\Route;

Route::apiResource('territories', TerritoriesController::class);
Route::apiResource('pass-durations', PassDurationsController::class);
Route::apiResource('age-categories', AgeCategoriesController::class);
Route::apiResource('passes', PassesController::class);