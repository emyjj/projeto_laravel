<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ConsultaController;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Consulta;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalMedicos = Medico::count();
    $totalPacientes = Paciente::count();
    $consultasAgendadas = Consulta::where('status', 'AGENDADA')->count();
    $consultasEncerradas = Consulta::where('status', 'ENCERRADA')->count();

    return view('dashboard', compact('totalMedicos', 'totalPacientes', 'consultasAgendadas', 'consultasEncerradas'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/medicos', [MedicoController::class, 'store'])->name('medicos.store');
    Route::get('/medicos', [MedicoController::class, 'index'])->name('medicos.index');
    Route::post('/pacientes', [PacienteController::class, 'store'])->name('pacientes.store');
    Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::get('/consultas', [ConsultaController::class, 'index'])->name('consultas.index');
    Route::post('/consultas', [ConsultaController::class, 'store'])->name('consultas.store');
    Route::patch('/consultas/{id}/status', [ConsultaController::class, 'updateStatus'])->name('consultas.updateStatus');
    });

require __DIR__.'/auth.php';
