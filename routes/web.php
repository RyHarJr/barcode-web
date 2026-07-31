<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ScanController;

Route::get('/', [ScanController::class, 'index'])->name('scan.index');
Route::get('/scan', [ScanController::class, 'search'])->name('scan.search');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/locations/export', [LocationController::class, 'export'])->name('locations.export');
    Route::resource('locations', LocationController::class)->except(['create', 'edit', 'show']);
    
    Route::get('/items/export', [ItemController::class, 'export'])->name('items.export');
    Route::resource('items', ItemController::class)->except(['create', 'edit', 'show']);

    Route::get('/items/{item}/barcode-print', [ItemController::class, 'printBarcode'])->name('items.barcode-print');

    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});
