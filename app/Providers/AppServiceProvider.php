<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\ClinicSetting;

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
        Schema::defaultStringLength(191);
        Paginator::useTailwind();

        // Share clinic settings globally with views safely
        View::composer('*', function ($view) {
            static $settings = null;
            if ($settings === null) {
                try {
                    if (Schema::hasTable('clinic_settings')) {
                        $settings = ClinicSetting::all()->pluck('value', 'key')->toArray();
                    } else {
                        $settings = [];
                    }
                } catch (\Throwable $e) {
                    $settings = [];
                }
            }
            $view->with('clinicSettings', $settings);
        });
    }
}
