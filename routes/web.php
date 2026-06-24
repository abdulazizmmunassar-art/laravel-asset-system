<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['admin'])->group(function () {
        Route::get('/employees', [AssetController::class, 'employees'])->name('assets.employees');
        Route::get('/employees/create', [AssetController::class, 'createEmployee'])->name('assets.employees.create');
        Route::post('/employees', [AssetController::class, 'storeEmployee'])->name('assets.employees.store');
        Route::post('/employees/{id}/toggle-role', [AssetController::class, 'toggleRole'])->name('assets.toggle-role');
        Route::delete('/employees/{id}', [AssetController::class, 'destroyEmployee'])->name('assets.employees.destroy');
        
        Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{id}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{id}', [AssetController::class, 'update'])->name('assets.update');
        Route::delete('/assets/{id}', [AssetController::class, 'destroy'])->name('assets.destroy');
        
        Route::get('/assignments/create', [AssetController::class, 'createAssignment'])->name('assets.assign.create');
        Route::post('/assignments', [AssetController::class, 'storeAssignment'])->name('assets.assign.store');
        Route::delete('/assets/{asset_id}/unassign', [AssetController::class, 'unassign'])->name('assets.unassign');
    });
    
});

require __DIR__.'/auth.php';