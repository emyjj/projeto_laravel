<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Medico;

class MedicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Medico::create([
            'nome' => 'Dr. João Silva',
            'crm' => '123456',
            'especialidade' => 'Cardiologia',
        ]);

        Medico::create([
            'nome' => 'Dra. Maria Souza',
            'crm' => '789012',
            'especialidade' => 'Dermatologia',
        ]);
    }
}
