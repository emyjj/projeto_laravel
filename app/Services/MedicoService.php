<?php

namespace App\Services;

use App\Repositories\MedicoRepository;

class MedicoService
{
    protected $medicoRepository;

    public function __construct(MedicoRepository $medicoRepository)
    {
        $this->medicoRepository = $medicoRepository;
    }

    public function listarTodos()
    {
        return $this->medicoRepository->all();
    }

    public function criarMedico(array $dados)
    {
        return $this->medicoRepository->create($dados);
    }

}