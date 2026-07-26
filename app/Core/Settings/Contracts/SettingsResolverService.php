<?php

namespace App\Core\Settings\Contracts;

use App\Core\Settings\Models\Setting;
use App\Foundation\Contracts\SettingsResolver;

class SettingsResolverService implements SettingsResolver
{
    public function get(string $key, mixed $default = null, ?int $organizationId = null): mixed
    {
        $setting = Setting::query()
            ->where('key', $key)
            ->where('organization_id', $organizationId)
            ->first()
            ?? Setting::query()
                ->where('key', $key)
                ->whereNull('organization_id')
                ->first();

        return $setting?->value ?? $default;
    }
}
