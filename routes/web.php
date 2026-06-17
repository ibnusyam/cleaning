<?php

use App\Http\Controllers\Admin\CleaningLogController as AdminCleaningLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MonthlyReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CleaningLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// ---- Auth ----
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---- CS (cleaning service) ----
Route::middleware(['auth', 'role:cs,admin'])->group(function () {
    Route::get('/cs/logs/create', [CleaningLogController::class, 'create'])->name('cs.logs.create');
    Route::post('/cs/logs', [CleaningLogController::class, 'store'])->name('cs.logs.store');
    Route::get('/cs/location-types/{type}/locations', [CleaningLogController::class, 'locationsByType'])
        ->name('cs.locations.by-type');
});

// ---- Admin ----
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/cleaning-logs', [AdminCleaningLogController::class, 'index'])->name('cleaning-logs');
    Route::delete('/cleaning-logs/{log}', [AdminCleaningLogController::class, 'destroy'])->name('cleaning-logs.destroy');
    Route::get('/monthly-report', [MonthlyReportController::class, 'index'])->name('monthly-report');
    Route::resource('users', UserController::class)->except(['show']);
});
