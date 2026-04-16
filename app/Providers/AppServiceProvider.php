<?php

namespace App\Providers;

use App\Models\MenuSection;
use App\Models\GeneralSettings;
use App\Observers\MenuSectionObserver;
use Illuminate\Support\ServiceProvider;
use App\Observers\GeneralSettingsObserver;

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
        GeneralSettings::observe(GeneralSettingsObserver::class);
        MenuSection::observe(MenuSectionObserver::class);
    }
}
