<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PaymentController;



// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);


Route::middleware('auth:sanctum')->group(function(){

    // Dashboard API
    Route::get('/dashboard-data',[AuthController::class,'dashboard']);

    // Logout
    Route::post('/logout',[AuthController::class,'logout'])->name('logout.user');

    // Payment APIs (optional add)
    Route::post('/payment/create',[PaymentController::class,'create']);
    Route::get('/payments',[PaymentController::class,'index']);

});


Route::post('/stripe/webhook', [PaymentController::class, 'webhook']);