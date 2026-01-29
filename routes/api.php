<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RouteController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\BlogPostController;
use App\Http\Controllers\Api\PendingStoryController;

use App\Http\Controllers\Api\ReservationController;

Route::get('/routes', [RouteController::class, 'index']);
Route::get('/packages', [PackageController::class, 'index']);
Route::get('/blog-posts', [BlogPostController::class, 'index']);
Route::post('/reservations', [ReservationController::class, 'store']);

Route::post('/reservations/create-payment', [ReservationController::class, 'createPaymentIntent']);

 Route::get('/routes/{id}', [RouteController::class, 'show']);
 Route::post('/pending-stories', [PendingStoryController::class, 'store']);
 