<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paciente;

class PacienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Paciente::create([
            'nome' => 'Carlos Oliveira',
            'cpf' => '123.456.789-00',
            'telefone' => '(11) 98765-4321',
        ]);

        Paciente::create([
            'nome' => 'Ana Santos',
            'cpf' => '987.654.321-00',
            'telefone' => '(21) 91234-5678',
        ]);
    }
}
