<?php

namespace App\Repositories;
use App\Models\Paciente;

class PacienteRepository
{
    public function all()
    {
        return Paciente::all();
    }

    public function create(array $data)
    {
        return Paciente::create($data);
    }

    public function find($id)
    {
        return Paciente::findOrFail($id);
    }
}