<?php

use App\Http\Controllers\AssetWorkflowController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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

    Route::get('/workflow/transfers', [AssetWorkflowController::class, 'transfers'])->name('workflow.transfers');
    Route::post('/workflow/transfers', [AssetWorkflowController::class, 'storeTransfer'])->name('workflow.transfers.store');
    Route::delete('/workflow/transfers/{id}', [AssetWorkflowController::class, 'destroyTransfer'])->name('workflow.transfers.destroy');

    Route::get('/workflow/maintenance', [AssetWorkflowController::class, 'maintenance'])->name('workflow.maintenance');
    Route::post('/workflow/maintenance', [AssetWorkflowController::class, 'storeMaintenance'])->name('workflow.maintenance.store');
    Route::put('/workflow/maintenance/{id}', [AssetWorkflowController::class, 'updateMaintenance'])->name('workflow.maintenance.update');
    Route::delete('/workflow/maintenance/{id}', [AssetWorkflowController::class, 'destroyMaintenance'])->name('workflow.maintenance.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});
