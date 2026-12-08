<?php

namespace App\Providers;

use App\Models\SystemSetting;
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
        View::composer(['layouts.app', 'layouts.guest'], function ($view): void {
            try {
                $schoolName = SystemSetting::getValue('nama_sekolah', 'SMK Rayon Pembinaan');
            } catch (\Throwable) {
                $schoolName = 'SMK Rayon Pembinaan';
            }

            $view->with('appSchoolName', $schoolName);
        });
    }
}
