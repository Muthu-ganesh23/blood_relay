<?php

use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\MedicineStockController;
use App\Http\Controllers\ProfileController;
use App\Models\BloodRequest;
use App\Models\MedicineStock;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard with live stats variables
Route::get('/dashboard', function () {
    $openRequests   = BloodRequest::where('status', 'open')->count();
    $readyDonors    = User::where('is_available', true)->count();
    $expiringSoon   = MedicineStock::where('is_expiring_soon', true)->count();
    $totalMedicines = MedicineStock::count();

    return view('dashboard', compact('openRequests', 'readyDonors', 'expiringSoon', 'totalMedicines'));
})->name('dashboard');

    // Blood Requests (Unified view + Accept route)
    Route::resource('blood-requests', BloodRequestController::class)
        ->only(['index', 'create', 'store']);
    Route::post('/blood-requests/{bloodRequest}/accept', [BloodRequestController::class, 'accept'])
        ->name('blood-requests.accept');

    // Medicine Stocks (Unified view + Add form)
    Route::resource('medicine-stocks', MedicineStockController::class)
        ->only(['index', 'create', 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';