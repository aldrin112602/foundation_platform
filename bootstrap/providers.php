<?php

use App\Core\Auth\Providers\AuthServiceProvider;
use App\Core\Organizations\Providers\OrganizationsServiceProvider;
use App\Core\Permissions\Providers\PermissionsServiceProvider;
use App\Core\Settings\Providers\SettingsServiceProvider;
use App\Core\Users\Providers\UsersServiceProvider;
use App\Foundation\Providers\FoundationServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    FoundationServiceProvider::class,
    AuthServiceProvider::class,
    OrganizationsServiceProvider::class,
    UsersServiceProvider::class,
    PermissionsServiceProvider::class,
    SettingsServiceProvider::class,
];
