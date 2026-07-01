<?php

namespace App\Policies;

use App\Models\User;

class ConsultaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'adm';
    }

    public function create(User $user): bool
    {
        return $user->role === 'adm';
    }

    public function update(User $user): bool
    {
        return $user->role === 'adm';
    }
}