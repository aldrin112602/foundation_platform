<?php

namespace App\Foundation\Contracts;

interface SettingsResolver
{
    public function get(string $key, mixed $default = null, ?int $organizationId = null): mixed;
}
