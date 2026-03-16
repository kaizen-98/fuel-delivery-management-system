<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeliveryController;

Route::get('/', [DashboardController::class, 'index']);

Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/customers/create', [CustomerController::class, 'create']);
Route::post('/customers', [CustomerController::class, 'store']);
Route::get('/customers/{id}/edit', [CustomerController::class, 'edit']);
Route::put('/customers/{id}', [CustomerController::class, 'update']);
Route::delete('/customers/{id}', [CustomerController::class, 'destroy']);

Route::get('/deliveries', [DeliveryController::class, 'index']);
Route::get('/deliveries/create', [DeliveryController::class, 'create']);
Route::post('/deliveries', [DeliveryController::class, 'store']);
Route::get('/deliveries/{id}/edit', [DeliveryController::class, 'edit']);
Route::put('/deliveries/{id}', [DeliveryController::class, 'update']);
Route::delete('/deliveries/{id}', [DeliveryController::class, 'destroy']);