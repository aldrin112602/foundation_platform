<?php

namespace App\Core\Settings\Providers;

use App\Core\Settings\Contracts\SettingsResolverService;
use App\Foundation\Contracts\SettingsResolver;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SettingsResolver::class, SettingsResolverService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Route::middleware('web')
            ->group(__DIR__.'/../Routes/web.php');
    }
}
