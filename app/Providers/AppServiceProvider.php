<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $company = $user?->company;
            $monthlyFixed = (float) config('hub.monthly_fixed_gel', 800);
            $variable = $company ? (float) $company->balance : 0.0;
            $view->with([
                'layoutUser' => $user,
                'layoutCompany' => $company,
                'layoutMonthlyFixedGel' => $monthlyFixed,
                'layoutVariableGel' => $variable,
                'layoutLiveTotalGel' => $monthlyFixed + $variable,
            ]);
        });
    }
}
