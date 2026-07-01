<?php

namespace App\Http\Controllers;

use App\Services\PacienteService;
use Illuminate\Http\Request;
use App\Models\Paciente;

class PacienteController extends Controller
{
    protected $pacienteService;

    public function __construct(PacienteService $pacienteService)
    {
        $this->pacienteService = $pacienteService;
    }

    public function store(Request $request)
    {
        $request->user()->can('create', Paciente::class) ?: abort(403);

        $dadosValidados = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:pacientes,cpf',
            'telefone' => 'required|string|max:20',
        ]);

        $this->pacienteService->criar($dadosValidados);

        return redirect()->route('pacientes.index')->with('success', 'Paciente cadastrado com sucesso!');
    }

     public function index(Request $request)
    {
        $request->user()->can('viewAny', Paciente::class) ?: abort(403);

        $pacientes = $this->pacienteService->listarTodos();
        return view('pacientes.index', compact('pacientes'));
    }
}