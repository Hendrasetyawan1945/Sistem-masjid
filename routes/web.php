<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImamController;
use App\Http\Controllers\Admin\KajianController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\InventarisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect dashboard based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin() || $user->isBendahara() || $user->isSekretaris()) {
        return redirect()->route('admin.dashboard');
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin,bendahara,sekretaris'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Imam Management (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('imam', ImamController::class);
        Route::resource('inventaris', InventarisController::class);
    });
    
    // Kajian Management (Admin & Sekretaris)
    Route::middleware('role:admin,sekretaris')->group(function () {
        Route::resource('kajian', KajianController::class);
    });
    
    // Keuangan Management (Admin & Bendahara)
    Route::middleware('role:admin,bendahara')->group(function () {
        Route::resource('keuangan', KeuanganController::class);
    });
});

require __DIR__.'/auth.php';
