<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\HeartbeatController;

Route::get('/devices', [DeviceController::class, 'index']);
Route::post('/devices', [DeviceController::class, 'store']);
Route::get('/devices/{device}', [DeviceController::class, 'show']);
Route::get('/heartbeats', [HeartbeatController::class, 'index']);
Route::post('/heartbeats', [HeartbeatController::class, 'store']);