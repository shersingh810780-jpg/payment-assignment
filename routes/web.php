<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\AuthController;    
use App\Http\Controllers\StripeController;


Route::get('/login',[AuthController::class,'loginView'])->name('login');
Route::post('/login',[AuthController::class,'login']);

Route::view('/register','register');

Route::get('/reset-password', [AuthController::class, 'resetPassword'])->name('reset.password');
Route::post('/reset-password', [AuthController::class, 'resetPasswordPost'])->name('reset.password.post');



Route::middleware('auth')->group(function(){

    // Dashboard
    Route::get('/dashboard', [PaymentController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile/{id}',[AuthController::class,'updateDate'])->name('profileUp');
    Route::put('/profile-update',[AuthController::class,'updateProfile'])->name('updateProfile');

    // Payment Form
    Route::get('/payment',[PaymentController::class,'paymentForm'])->name('payment');

    // Create Payment
    Route::post('/payment/create',[PaymentController::class,'create'])->name('create.payment');

    // Stripe
    Route::get('/stripe/{id}',[StripeController::class,'pay'])->name('stripe.pay');
    Route::get('/razorpay-pay/{id}', [StripeController::class, 'razorpayPay']);

    // Success & Cancel
    Route::get('/success/{id}',[StripeController::class,'success'])->name('payment.success');
    Route::get('/cancel/{id}',[StripeController::class,'cancel'])->name('payment.cancel');

    // Razorpay Success & Cancel

    Route::get('/razorpay-success/{id}', [StripeController::class, 'razorpaySuccess']);
    Route::get('/razorpay-cancel/{id}', [StripeController::class, 'razorpayCancel']);
});