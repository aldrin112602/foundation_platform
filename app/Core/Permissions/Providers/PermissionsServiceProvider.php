<?php

namespace App\Core\Permissions\Providers;

use App\Core\Permissions\Contracts\PermissionCheckerService;
use App\Foundation\Contracts\PermissionChecker;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class PermissionsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PermissionChecker::class, PermissionCheckerService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Route::middleware('web')
            ->group(__DIR__.'/../Routes/web.php');
    }
}
