<?php

namespace App\Http\Controllers;

use App\Services\MedicoService;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    protected $medicoService;

    public function __construct(MedicoService $medicoService)
    {
        $this->medicoService = $medicoService;
    }

    public function index()
    {
        $medicos = $this->medicoService->listarTodos();

        return view('medicos.index', compact('medicos'));
    }
}
