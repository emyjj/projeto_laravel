<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paciente extends Model
{
    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
    ];

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamentos::class);
    }
}
