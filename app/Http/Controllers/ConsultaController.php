<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use App\Models\Medico;
use App\Models\Paciente;
use App\Services\ConsultaService;

class ConsultaController extends Controller
{
    protected $consultaService;

    public function __construct(ConsultaService $consultaService)
    {
        $this->consultaService = $consultaService;
    }

    public function index(Request $request)
    {
        $request->user()->can('gerenciar', Consulta::class) ?: abort(403);

        $medicos = Medico::all();
        $pacientes = Paciente::all();
        $consultas = Consulta::with(['medico', 'paciente'])->get();

        return view('consultas.index', compact('consultas', 'medicos', 'pacientes'));
    }

    public function store(Request $request)
    {
        $request->user()->can('gerenciar', Consulta::class) ?: abort(403);

        if ($request->has('data_hora') && !empty($request->input('data_hora'))) {
            try {
                $dataFormatada = \Illuminate\Support\Carbon::parse($request->input('data_hora'))->format('Y-m-d H:i:s');
                $request->merge(['data_hora' => $dataFormatada]);
            } catch (\Exception $e) {
                // Falha silenciosa
            }
        }
        
        $validatedData = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'medico_id' => 'required|exists:medicos,id',
            'paciente_id' => 'required|exists:pacientes,id',
            'data_hora' => 'required|date',
        ])->validate();

        $this->consultaService->agendar($validatedData);

        return redirect()->route('consultas.index')->with('success', 'Consulta agendada com sucesso!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->user()->can('gerenciar', Consulta::class) ?: abort(403);

       
        $status = strtoupper($request->input('status'));

       
        $consulta = Consulta::findOrFail($id);
        $consulta->status = $status;
        $consulta->save();

        return redirect()->route('consultas.index')->with('success', 'Status da consulta atualizado com sucesso!');
    }
}