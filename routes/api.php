<?php

use App\Http\Controllers\API\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix("auth")->group(function(){
    Route::post("login",[AuthController::class,"login"]);
    Route::post("register",[AuthController::class,"register"]);

    Route::middleware("api")->prefix("user")->group(function(){
        Route::get('/refresh' , [AuthController::class,"refresh"]);
        Route::get('/logout' , [AuthController::class,"logout"]);
    });

});