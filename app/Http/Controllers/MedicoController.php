<?php

namespace App\Http\Controllers;

use App\Services\MedicoService;
use Illuminate\Http\Request;
use App\Models\Medico;

class MedicoController extends Controller
{
    protected $medicoService;

    public function __construct(MedicoService $medicoService)
    {
        $this->medicoService = $medicoService;
    }

    public function index(Request $request)
    {
        $request->user()->can('gerenciar', Medico::class) ?: abort(403);

        $medicos = $this->medicoService->listarTodos();
        return view('medicos.index', compact('medicos'));
    }

    public function store(Request $request)
    {
        $request->user()->can('gerenciar', Medico::class) ?: abort(403);

        $dadosValidados = $request->validate([
            'nome' => 'required|string|max:255',
            'especialidade' => 'required|string|max:255',
            'crm' => 'required|string|max:20|unique:medicos,crm',
        ]);

        $this->medicoService->criar($dadosValidados);

        return redirect()->route('medicos.index')->with('success', 'Médico cadastrado com sucesso!');
    }
}