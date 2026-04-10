<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\User;

class UserObserver
{
    public function created(User $user): void
    {
        AuditLog::record('pengguna', 'User', $user->id, 'created', null, [
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
        ]);
    }

    public function updated(User $user): void
    {
        $dirty = $user->getDirty();
        // Never log password changes in plaintext
        unset($dirty['password'], $dirty['remember_token'], $dirty['last_login_at']);

        if (empty($dirty)) return;

        AuditLog::record('pengguna', 'User', $user->id, 'updated',
            array_intersect_key($user->getOriginal(), $dirty),
            $dirty
        );
    }

    public function deleted(User $user): void
    {
        AuditLog::record('pengguna', 'User', $user->id, 'deleted', [
            'name' => $user->name,
            'email' => $user->email,
        ], null);
    }
}
