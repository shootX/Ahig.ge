<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Web\AdminUsersController;
use App\Http\Controllers\Web\BillingController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HubExportController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\SearchController;
use App\Http\Controllers\Web\SettingsController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();
    if ($user && $user->isPlatformStaff()) {
        return redirect()->route('search.index');
    }

    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        $home = $request->user()->isPlatformStaff() ? 'search.index' : 'dashboard';

        return redirect()->route($home)->with('status', __('hub.register.verify_done'));
    })->middleware(['auth', 'signed', 'throttle:6,1'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route(
                $request->user()->isPlatformStaff() ? 'search.index' : 'dashboard'
            );
        }
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', __('hub.register.verify_sent'));
    })->middleware('throttle:6,1')->name('verification.send');

    Route::get('register/thank-you', [RegisterController::class, 'thankYou'])->name('register.thank-you');

    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('search', [SearchController::class, 'index'])->name('search.index');
    Route::get('billing', [BillingController::class, 'index'])->name('billing.index');
    Route::get('billing/download/{month}', [BillingController::class, 'download'])
        ->where('month', '\d{4}-\d{2}')
        ->name('billing.download');
    Route::get('exports/master.xlsx', [HubExportController::class, 'downloadMaster'])
        ->middleware('platform.staff')
        ->name('exports.master');
    Route::get('exports/test-data.xlsx', [HubExportController::class, 'downloadTestData'])
        ->middleware('platform.staff')
        ->name('exports.test_data');

    Route::middleware('platform.staff')->prefix('admin')->name('admin.')->group(function () {
        Route::get('users', [AdminUsersController::class, 'index'])->name('users.index');
        Route::get('users/create', [AdminUsersController::class, 'create'])->name('users.create');
        Route::post('users', [AdminUsersController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [AdminUsersController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [AdminUsersController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [AdminUsersController::class, 'destroy'])->name('users.destroy');
        Route::post('users/{id}/restore', [AdminUsersController::class, 'restore'])
            ->whereNumber('id')
            ->name('users.restore');
        Route::post('users/{user}/toggle-active', [AdminUsersController::class, 'toggleActive'])->name('users.toggle-active');
        Route::get('users/{user}/invoices', [AdminUsersController::class, 'invoices'])->name('users.invoices');
        Route::get('users/{user}/invoices/{month}/download', [AdminUsersController::class, 'downloadInvoice'])
            ->where('month', '\d{4}-\d{2}')
            ->name('users.invoices.download');
    });
    Route::get('settings', SettingsController::class)->name('settings.index');

    Route::get('reports/vehicle/{vin}', [ReportController::class, 'vehicle'])
        ->where('vin', '[A-Za-z0-9\-]+')
        ->name('reports.vehicle');
    Route::get('reports/vehicle/{vin}/pdf', [ReportController::class, 'downloadPdf'])
        ->where('vin', '[A-Za-z0-9\-]+')
        ->name('reports.vehicle.pdf');
    Route::get('reports/person/{driver}', [ReportController::class, 'person'])->name('reports.person');
});
