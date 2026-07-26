<?php

namespace App\Foundation\Contracts;

use App\Models\User;

interface PermissionChecker
{
    public function can(User $user, string $permission, ?int $organizationId = null): bool;

    /**
     * @param  iterable<string>  $permissions
     */
    public function canAny(User $user, iterable $permissions, ?int $organizationId = null): bool;
}
