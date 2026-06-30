<?php

namespace App\Services;

use App\Repositories\PacienteRepository;

class PacienteService
{
    protected $pacienteRepository;

    public function __construct(PacienteRepository $pacienteRepository)
    {
        $this->pacienteRepository = $pacienteRepository;
    }

    public function listarTodos()
    {
        return $this->pacienteRepository->all();
    }

    public function criar(array $dados)
    {
        return $this->pacienteRepository->create($dados);
    }
}