<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeviceController; // เช็คว่าไม่มีคำว่า Api


Route::post('/device/{uid}/control', [DeviceController::class, 'control']);
Route::post('/devices/save', [DeviceController::class, 'save']);
Route::post('/system/throttle', [DeviceController::class, 'updateThrottle']);
Route::post('/device/{uid}/control', [DeviceController::class, 'toggle']);
Route::post('/system/throttle', [App\Http\Controllers\DeviceController::class, 'updateThrottle']);