<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController2;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// //api.php
// Route::apiResource('/apiProducts', apiController::class);
Route::get('/apiProducts', [ApiController::class, 'index']);
Route::post('/apiProducts', [ApiController::class, 'store']);
Route::get('/apiProducts/{id}', [ApiController::class, 'show']);
Route::post('/apiProducts/{id}', [ApiController::class, 'update']);
Route::delete('/apiProducts/{id}', [ApiController::class, 'destroy']);


Route::post('/login', [AuthController2::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController2::class, 'logout']);


