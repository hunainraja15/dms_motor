<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\TrimLevelController;
use App\Http\Controllers\AccessoryController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\TransmissionController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\DownloadController;

// Route to the dashboard
Route::get('/', [ProfileController::class, 'verify'])->middleware(['auth', 'verified']);

Route::get('/dashboard', [ProfileController::class, 'verify'] )->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::get('/access', [ProfileController::class, 'verify'])->name('access');

    

    // User Routs
    Route::resource('user', UserController::class);
    Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');
    Route::post('/user/status', [UserController::class, 'status'])->name('user.status');


    
    
    // Model Routes
    Route::get('/model', [ModelController::class, 'index'])->name('model.index');
    Route::post('/model/store', [ModelController::class, 'store'])->name('model.store');
    Route::delete('/model/destroy/{id}', [ModelController::class, 'destroy'])->name('model.destroy');
    Route::post('/model/update/{id}', [ModelController::class, 'update'])->name('model.update');
    
    
    // Trim Level Route
    Route::resource('trim_level', TrimLevelController::class);

// accessories Routs
    Route::resource('accessories', AccessoryController::class);
    

    // Car Routs
    Route::resource('cars', CarController::class);


    // Transmission Routs
    Route::resource('transmissions', TransmissionController::class);
    
    
    // Production Routes
    Route::resource('production_phases', ProductionController::class);
    Route::get('/car_production', [ProductionController::class, 'car_production'])->name('car_production.index');
    
    
    // Dealer Routes
    Route::resource('dealer', DealerController::class);
    
    
    // Purchase Routes
    Route::resource('purchase', PurchaseController::class);
    Route::get('/purchase/invoice/{id}', [PurchaseController::class, 'invoice'])->name('purchase.invoice');
    
    

    Route::get('/download/csv', [DownloadController::class, 'csv'])->name('download.csv');
    Route::get('/download/purchase/csv', [DownloadController::class, 'purchaseCsv'])->name('download.purchase.csv');
    

    
    
});

require __DIR__.'/auth.php';
