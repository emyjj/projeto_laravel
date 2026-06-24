<?php

namespace App\Repositories;
use App\Models\Medico;

class MedicoRepository
{
    public function all()
    {
        return Medico::all();
    }

    public function create(array $data)
    {
        return Medico::create($data);
    }

    public function find($id)
    {
        return Medico::findOrFail($id);
    }
}