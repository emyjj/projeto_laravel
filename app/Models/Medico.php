<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OwenIt\Auditing\Contracts\Auditable;

class Medico extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'nome',
        'crm',
        'especialidade',
    ];

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamentos::class);
    }
}
