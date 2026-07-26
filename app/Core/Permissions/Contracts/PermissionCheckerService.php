<?php

namespace App\Core\Permissions\Contracts;

use App\Foundation\Contracts\PermissionChecker;
use App\Models\User;

class PermissionCheckerService implements PermissionChecker
{
    public function can(User $user, string $permission, ?int $organizationId = null): bool
    {
        if ($organizationId !== null && $user->hasRole('super-admin')) {
            return true;
        }

        return $user->can($permission);
    }

    public function canAny(User $user, iterable $permissions, ?int $organizationId = null): bool
    {
        foreach ($permissions as $permission) {
            if ($this->can($user, $permission, $organizationId)) {
                return true;
            }
        }

        return false;
    }
}
