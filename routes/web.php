<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StationController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [StationController::class, 'index'])->name('stations.index');
    Route::get('/stations/{slug}', [StationController::class, 'show'])->name('stations.show');
    Route::resource('stations', StationController::class)->except(['index', 'show']);

    // Toggle ON/OFF
    Route::post('/stations/{id}/toggle', [StationController::class, 'toggle'])->name('stations.toggle');

    // Update Schedule
    Route::post('/stations/{id}/update-schedule', [StationController::class, 'updateSchedule'])->name('stations.updateSchedule');

    // Update Settings (schedule จากหน้า index)
    Route::post('/stations/update-settings', [StationController::class, 'updateSettings']);

    // Robot page
    Route::get('/robot', function () {
        return view('stations.control');
    })->name('robot.control');

    // Devices
    Route::get('/devices/create', [DeviceController::class, 'create'])->name('devices.create');
    Route::post('/devices/save', [DeviceController::class, 'save'])->name('devices.save');
    Route::post('/device/{id}/on', [DeviceController::class, 'turnOn'])->name('device.on');
    Route::post('/device/{id}/off', [DeviceController::class, 'turnOff'])->name('device.off');

    // API group เดิม
    Route::prefix('api')->group(function () {
        Route::post('/devices/save', [DeviceController::class, 'save'])->name('api.devices.save');
        Route::post('/device/{uid}/control', [DeviceController::class, 'control'])->name('api.devices.control');
        Route::post('/system/throttle', [DeviceController::class, 'updateThrottle'])->name('api.system.throttle');

        // 🔥 Robot routes ใหม่ — อยู่ใน prefix('api') ถูกต้องแล้ว
        Route::post('/robot/control',  [DeviceController::class, 'robotControl'])->name('api.robot.control');
        Route::post('/robot/throttle', [DeviceController::class, 'robotThrottle'])->name('api.robot.throttle');
        Route::post('/robot/toggle',   [DeviceController::class, 'robotToggle'])->name('api.robot.toggle');
    });

    // Reports
    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports.index');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});