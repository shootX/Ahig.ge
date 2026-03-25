<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Web\BillingController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HubExportController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\SearchController;
use App\Http\Controllers\Web\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('search', [SearchController::class, 'index'])->name('search.index');
    Route::get('billing', [BillingController::class, 'index'])->name('billing.index');
    Route::get('billing/download/{month}', [BillingController::class, 'download'])
        ->where('month', '\d{4}-\d{2}')
        ->name('billing.download');
    Route::get('exports/master.xlsx', [HubExportController::class, 'downloadMaster'])
        ->name('exports.master');
    Route::get('settings', SettingsController::class)->name('settings.index');

    Route::get('reports/vehicle/{vin}', [ReportController::class, 'vehicle'])
        ->where('vin', '[A-Za-z0-9\-]+')
        ->name('reports.vehicle');
    Route::get('reports/vehicle/{vin}/pdf', [ReportController::class, 'downloadPdf'])
        ->where('vin', '[A-Za-z0-9\-]+')
        ->name('reports.vehicle.pdf');
    Route::get('reports/person/{driver}', [ReportController::class, 'person'])->name('reports.person');
});
