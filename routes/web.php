<?php

use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\MedicineStockController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RelayResponseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Blood Requests (Separate Pages)
    Route::get('/blood-requests', [BloodRequestController::class, 'index'])->name('blood-requests.index');
    Route::get('/blood-requests/create', [BloodRequestController::class, 'create'])->name('blood-requests.create');
    Route::post('/blood-requests', [BloodRequestController::class, 'store'])->name('blood-requests.store');
    Route::get('/blood-requests/{bloodRequest}', [BloodRequestController::class, 'show'])->name('blood-requests.show');
    Route::post('/blood-requests/{bloodRequest}/respond', [RelayResponseController::class, 'store'])->name('blood-requests.respond');

    // Medicine Stocks (Separate Pages)
    Route::get('/medicine-stocks', [MedicineStockController::class, 'index'])->name('medicine-stocks.index');
    Route::get('/medicine-stocks/create', [MedicineStockController::class, 'create'])->name('medicine-stocks.create');
    Route::post('/medicine-stocks', [MedicineStockController::class, 'store'])->name('medicine-stocks.store');
});

require __DIR__.'/auth.php';