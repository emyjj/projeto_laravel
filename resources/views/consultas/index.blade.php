<x-app-layout>
    <div class="bg-gray-100 border-b border-gray-200 py-4 px-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800">
            SISTEMA MÉDICO - AGENDAMENTO DE CONSULTAS
        </h2>
    </div>

    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-6" style="display: block;">
        
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded shadow-sm" style="margin-bottom: 16px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white border border-gray-300 rounded shadow-sm p-6 mb-6" style="margin-bottom: 24px;">
            <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">Marcar Nova Consulta</h3>
            
            <form action="{{ route('consultas.store') }}" method="POST">
                @csrf
                
                <div class="mb-4" style="margin-bottom: 16px;">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Médico Responsável</label>
                    <select name="medico_id" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                        <option value="">Selecione o médico...</option>
                        @foreach($medicos as $medico)
                            <option value="{{ $medico->id }}">Dr(a). {{ $medico->nome }} ({{ $medico->especialidade }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4" style="margin-bottom: 16px;">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Paciente</label>
                    <select name="paciente_id" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                        <option value="">Selecione o paciente...</option>
                        @foreach($pacientes as $paciente)
                            <option value="{{ $paciente->id }}">{{ $paciente->nome }} (CPF: {{ $paciente->cpf }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4" style="margin-bottom: 16px;">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Data e Horário</label>
                    <input type="datetime-local" name="data_hora" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                    @error('data_hora')
                        <span class="text-red-600 text-xs mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded shadow-sm">
                    Confirmar Agendamento
                </button>
            </form>
        </div>

        <div class="bg-white border border-gray-300 rounded shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">Consultas Marcadas na Agenda</h3>
            
            <table class="w-full text-left border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200 text-gray-700 text-sm font-semibold border-b border-gray-300">
                        <th class="p-3 border border-gray-300">Data / Hora (Início - Fim)</th>
                        <th class="p-3 border border-gray-300">Médico</th>
                        <th class="p-3 border border-gray-300">Paciente</th>
                        <th class="p-3 border border-gray-300 text-center">Status</th>
                        <th class="p-3 border border-gray-300 text-center">Ações</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-200">
                    @forelse($consultas as $consulta)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border border-gray-300 font-mono">
                                {{ date('d/m/Y H:i', strtotime($consulta->data_hora)) }}h - 
                                {{ date('H:i', strtotime($consulta->data_hora . ' +30 minutes')) }}h
                            </td>
                            <td class="p-3 border border-gray-300 font-medium text-gray-800">Dr(a). {{ $consulta->medico->nome }}</td>
                            <td class="p-3 border border-gray-300">{{ $consulta->paciente->nome }}</td>
                            
                            <td class="p-3 border border-gray-300 text-center">
                                @if(strtolower($consulta->status) === 'agendada')
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-bold uppercase">Agendada</span>
                                @elseif(strtolower($consulta->status) === 'encerrada' || strtolower($consulta->status) === 'realizada')
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold uppercase">Encerrada</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold uppercase">Cancelada</span>
                                @endif
                            </td>

                            <td class="p-3 border border-gray-300 text-center">
                                @if(strtolower($consulta->status) === 'agendada')
                                    <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                                        
                                        <form action="{{ route('consultas.updateStatus', $consulta->id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="encerrada">
                                            <button type="submit" style="background-color: #16a34a; color: white; font-weight: bold; padding: 4px 8px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px;">
                                                Encerrar
                                            </button>
                                        </form>

                                        <form action="{{ route('consultas.updateStatus', $consulta->id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelada">
                                            <button type="submit" style="background-color: #dc2626; color: white; font-weight: bold; padding: 4px 8px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px;">
                                                Cancelar
                                            </button>
                                        </form>

                                    </div>
                                @else
                                    <span style="color: #9ca3af; font-style: italic; font-size: 12px;">Histórico</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 border border-gray-300 text-center text-gray-400 italic">
                                Nenhuma consulta agendada no sistema até o momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>