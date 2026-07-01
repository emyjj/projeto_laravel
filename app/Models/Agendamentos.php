<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Contracts\Auditable;

class Agendamentos extends Model implements Auditable
{

    use \OwenIt\Auditing\Auditable;
    
    protected $fillable = [
        'medico_id',
        'paciente_id',
        'data_hora',
        'status',
    ];

    public function medico(): BelongsTo
    {
        return $this->belongsTo(Medico::class);
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }
}
