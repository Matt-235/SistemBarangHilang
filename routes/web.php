<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserLaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SuperadminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/laporan/{id}', [PublicController::class, 'show'])->name('laporan.show');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'superadmin') {
        return redirect()->route('superadmin.dashboard');
    } elseif (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Role User
    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserLaporanController::class, 'index'])->name('dashboard');
        Route::get('/laporan/create', [UserLaporanController::class, 'create'])->name('laporan.create');
        Route::post('/laporan', [UserLaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan/{id}/edit', [UserLaporanController::class, 'edit'])->name('laporan.edit');
        Route::put('/laporan/{id}', [UserLaporanController::class, 'update'])->name('laporan.update');
        Route::delete('/laporan/{id}', [UserLaporanController::class, 'destroy'])->name('laporan.destroy');
    });

    // Role Admin
    Route::middleware('role:admin,superadmin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::put('/laporan/{id}/status', [AdminController::class, 'updateStatus'])->name('laporan.update_status');
    });

    // Role Superadmin
    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [SuperadminController::class, 'dashboard'])->name('dashboard');
        
        // Manajemen Users
        Route::get('/users', [SuperadminController::class, 'userIndex'])->name('users.index');
        Route::get('/users/create', [SuperadminController::class, 'userCreate'])->name('users.create');
        Route::post('/users', [SuperadminController::class, 'userStore'])->name('users.store');
        Route::get('/users/{id}/edit', [SuperadminController::class, 'userEdit'])->name('users.edit');
        Route::put('/users/{id}', [SuperadminController::class, 'userUpdate'])->name('users.update');
        Route::delete('/users/{id}', [SuperadminController::class, 'userDestroy'])->name('users.destroy');

        // Monitoring Logs
        Route::get('/logs', [SuperadminController::class, 'logIndex'])->name('logs.index');
    });
});

require __DIR__.'/auth.php';
