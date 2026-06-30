<?php

namespace App\Repositories;
use App\Models\Consulta;

class ConsultaRepository
{
    public function findMedicosNoHorario($medicoId, $dataHora)
    {
        return Consulta::where('medico_id', $medicoId)
            ->where('data_hora', $dataHora)
            ->where('status', 'agendada')
            ->first();
    }

    public function create(array $data)
    {
        return Consulta::create($data);
    }

    public function findById($id)
    {
        return \App\Models\Consulta::findOrFail($id);
    }

    public function updateStatus($id, $status)
    {
        $consulta = $this->findById($id);
        $consulta->status = $status;
        $consulta->save();
        
        return $consulta;
    }
}