<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Forms\PriceScheduleController;
use App\Http\Controllers\Forms\VehicleHireController; 
use App\Http\Controllers\Forms\CustomerQuotationController;
use App\Http\Controllers\Forms\FinancialProposalController;
use App\Http\Controllers\Forms\PrintingEstimateController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Protected Routes (Auth Required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('price-schedules', PriceScheduleController::class);

    // vehicl hire routes
    Route::resource('vehicle-hires', VehicleHireController::class);

    // customer quotation routes
    Route::resource('customer-quotations', CustomerQuotationController::class);
    Route::resource('financial-proposals', FinancialProposalController::class);

    // Printing Estimates (Chhapakhana)
    Route::resource('printing-estimates', PrintingEstimateController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';