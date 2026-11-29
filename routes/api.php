<?php

use App\Http\Controllers\authentication\LoginController;
use App\Http\Controllers\authentication\LogoutController;
use App\Http\Controllers\authentication\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//




//AUTHENTICATION
Route::prefix('auth')->group(function () {
    Route::post('register', [RegisterController::class, 'register'])->middleware('throttle:5,1');;
    Route::post('login', [LoginController::class, 'login'])->middleware('throttle:5,1');;
    Route::post('logout', [LogoutController::class, 'logout'])->middleware('auth:sanctum');
});
