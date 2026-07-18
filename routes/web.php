<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MasterDataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [InventoryController::class, 'showLoginForm'])->name('login');
Route::post('/login', [InventoryController::class, 'login'])->name('login.post');
Route::post('/logout', [InventoryController::class, 'logout'])->name('logout');

Route::middleware('web')->group(function () {
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

    Route::get('/master/categories', [MasterDataController::class, 'categories'])->name('master.categories');
    Route::post('/master/categories', [MasterDataController::class, 'storeCategory'])->name('master.categories.store');
    Route::delete('/master/categories/{id}', [MasterDataController::class, 'destroyCategory'])->name('master.categories.destroy');

    Route::get('/master/locations', [MasterDataController::class, 'locations'])->name('master.locations');
    Route::post('/master/locations', [MasterDataController::class, 'storeLocation'])->name('master.locations.store');
    Route::delete('/master/locations/{id}', [MasterDataController::class, 'destroyLocation'])->name('master.locations.destroy');

    Route::get('/master/suppliers', [MasterDataController::class, 'suppliers'])->name('master.suppliers');
    Route::post('/master/suppliers', [MasterDataController::class, 'storeSupplier'])->name('master.suppliers.store');
    Route::delete('/master/suppliers/{id}', [MasterDataController::class, 'destroySupplier'])->name('master.suppliers.destroy');
});
