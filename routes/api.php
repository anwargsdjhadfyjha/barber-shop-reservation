<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\PackageController;


// جميع Services
Route::get('/services', [ServiceController::class, 'index']);

// Service واحد
Route::get('/services/{id}', [ServiceController::class, 'show']);

Route::post('/bookings', [BookingController::class, 'store']);

Route::post('/admin/login', [AdminController::class, 'login']);


Route::middleware('auth:sanctum')->prefix('admin')->group(function() {
    Route::get('/bookings', [AdminBookingController::class, 'index']);
    Route::put('/bookings/{id}', [AdminBookingController::class, 'update']);
    Route::delete('/bookings/{id}', [AdminBookingController::class, 'destroy']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/services', [AdminServiceController::class, 'index']);
    Route::post('/admin/services', [AdminServiceController::class, 'store']);
    Route::delete('/admin/services/{id}', [AdminServiceController::class, 'destroy']);
});




Route::post('/admin/register', [AdminAuthController::class, 'register']);



Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/dashboard', [UserController::class, 'dashboard']);
    Route::post('/logout', [UserController::class, 'logout']);
});



Route::get('/packages', [PackageController::class, 'index']); // public

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::apiResource('packages', AdminPackageController::class);
});