<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Store')->name('home');

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::post('admin-users', [AdminUserController::class, 'store'])->name('admin-users.store');
    Route::patch('admin-users/{adminUser}', [AdminUserController::class, 'update'])->name('admin-users.update');
    Route::delete('admin-users/{adminUser}', [AdminUserController::class, 'destroy'])->name('admin-users.destroy');
});

require __DIR__.'/settings.php';
