<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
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

    Route::get('/products/template', [ProductController::class, 'downloadTemplate'])->name('products.template');
    Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
    Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
    Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
    Route::resource('products', ProductController::class)->except(['create', 'edit', 'show']);
    
    Route::get('/items/template', [ItemController::class, 'downloadTemplate'])->name('items.template');
    Route::post('/items/import', [ItemController::class, 'import'])->name('items.import');
    Route::get('/items/export', [ItemController::class, 'export'])->name('items.export');
    Route::resource('items', ItemController::class)->except(['create', 'edit', 'show']);

    Route::get('/items/{item}/barcode-print', [ItemController::class, 'printBarcode'])->name('items.barcode-print');

    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});
