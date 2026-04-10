<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Base policy with Spatie permission checks.
 * Each resource policy extends this and sets $permissionPrefix.
 */
abstract class BasePolicy
{
    /**
     * The permission prefix for this policy.
     * Example: 'user', 'student', 'curriculum_version'
     */
    abstract protected function permissionPrefix(): string;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_' . $this->permissionPrefix());
    }

    public function view(User $user, Model $record): bool
    {
        return $user->hasPermissionTo('view_' . $this->permissionPrefix());
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_' . $this->permissionPrefix());
    }

    public function update(User $user, Model $record): bool
    {
        return $user->hasPermissionTo('update_' . $this->permissionPrefix());
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->hasPermissionTo('delete_' . $this->permissionPrefix());
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('delete_' . $this->permissionPrefix());
    }

    /**
     * Super Admin bypasses all permissions.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('Super Admin')) {
            return true;
        }

        return null;
    }
}
