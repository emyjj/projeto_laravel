<?php

namespace App\Services;

use App\Repositories\ConsultaRepository;
use Illuminate\validation\ValidationException;
use Illuminate\Support\Carbon;

class ConsultaService
{
    protected $consultaRepository;

    public function __construct(ConsultaRepository $consultaRepository)
    {
        $this->consultaRepository = $consultaRepository;
    }

    public function agendar(array $dados)
    {
        $dataConsulta = Carbon::parse($dados['data_hora']);


        if ($dataConsulta->isPast()) {
            throw ValidationException::withMessages(['data_hora' => 'Não é possível agendar consultas no passado.']);
        }


        $hora = $dataConsulta->hour;
        if ($hora < 8 || $hora >= 19) {
            throw ValidationException::withMessages(['data_hora' => 'O atendimento é restrito ao horário comercial (08:00 às 19:00).']);
        }


        $medicoOcupado = $this->consultaRepository->findMedicosNoHorario($dados['medico_id'], $dados['data_hora']);
        if ($medicoOcupado) {
            throw ValidationException::withMessages(['data_hora' => 'Este médico já possui uma consulta agendada para este horário.']);
        }

        $dados['status'] = 'AGENDADA';
        return $this->consultaRepository->create($dados);
    }

    public function alterarStatus($id, $status)
    {
        $status = strtoupper($status);
      
        $statusPermitidos = ['AGENDADA', 'REALIZADA', 'CANCELADA', 'ENCERRADA'];
        
        if (!in_array($status, $statusPermitidos)) {
            throw new \InvalidArgumentException('Status de consulta inválido.');
        }

        return $this->consultaRepository->updateStatus($id, $status);
    }
}