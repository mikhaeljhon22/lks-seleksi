<?php

use App\Http\Controllers\Api\Authenticate\Societies as SocietiesController;
use App\Http\Controllers\Validations\ValidationsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/v1/auth/login', [SocietiesController::class, 'authenticate']);
Route::post('/v1/auth/logout', [SocietiesController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/v1/validation', [ValidationsController::class, 'validateRequest'])->middleware('auth:sanctum');
Route::get('/v1/validation', [ValidationsController::class, 'getValidations'])->middleware('auth:sanctum');
