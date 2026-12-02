<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('logout',[AuthController::class,'logout']);
    Route::get('trips/public',[TripController::class,'publicIndex']);
    Route::post('trips/{trip}/confirm',[TripController::class,'confirm']);
    Route::post('trips/{trip}/duplicate',[TripController::class,'duplicate']);
    Route::apiResource('trips',TripController::class);
    Route::apiResource('trips.activities',ActivityController::class)->shallow()->scoped();
});

