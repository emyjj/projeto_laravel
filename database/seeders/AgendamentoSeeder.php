<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Consulta;

class AgendamentoSeeder extends Seeder
{
    public function run(): void
    {
        Consulta::create([
            'medico_id' => 1,
            'paciente_id' => 1,
            'data_hora' => '2026-07-01 10:00:00',
            'status' => 'AGENDADA',
        ]);

            Consulta::create([
            'medico_id' => 2,
            'paciente_id' => 2,
            'data_hora' => '2026-07-23 11:00:00',
            'status' => 'AGENDADA',
        ]);
    }
}