<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\Manager\DeviceTransferRequestController;
use App\Http\Controllers\Manager\EmployeeController;
use App\Http\Controllers\Manager\RoleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'tenant', 'single.device'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('items', ItemController::class)->except('show');

    Route::middleware('owner')->prefix('manager')->name('manager.')->group(function () {
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

        // Manajemen Karyawan & Token
        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::patch('/employees/{employee}/toggle-active', [EmployeeController::class, 'toggleActive'])->name('employees.toggle-active');
        Route::post('/employees/{employee}/regenerate-token', [EmployeeController::class, 'regenerateToken'])->name('employees.regenerate-token');
        Route::post('/employees/{employee}/reset-device', [EmployeeController::class, 'resetDevice'])->name('employees.reset-device');

        // Persetujuan Pindah Perangkat
        Route::post('/device-transfer-requests/{deviceTransferRequest}/approve', [DeviceTransferRequestController::class, 'approve'])
            ->name('device-transfers.approve');
        Route::post('/device-transfer-requests/{deviceTransferRequest}/reject', [DeviceTransferRequestController::class, 'reject'])
            ->name('device-transfers.reject');
    });
});

require __DIR__.'/auth.php';