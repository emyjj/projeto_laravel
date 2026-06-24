<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Agendamentos;

class AgendamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Agendamentos::create([
            'medico_id' => 1,
            'paciente_id' => 1,
            'data_hora' => '2026-07-01 10:00:00',
            'status' => 'Confirmado',
            'observacoes' => 'Consulta de rotina',
        ]);
    }
}
