<?php

namespace App\Policies;

use App\Models\Medico;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MedicoPolicy
{
    public function gerenciar(User $user): bool
    {
        return $user->role === 'adm';
    }
}
