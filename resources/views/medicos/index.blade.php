<x-app-layout>
    <div class="bg-gray-100 border-b border-gray-200 py-4 px-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800">
            SISTEMA MÉDICO - GERENCIAMENTO DE MÉDICOS
        </h2>
    </div>

    <div class="max-w-6xl mx-auto px-4">
        <div class="bg-white border border-gray-300 rounded shadow-sm p-6">
            
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h3 class="text-lg font-bold text-gray-700">Médicos Cadastrados</h3>
                <button class="bg-blue-600 text-white text-sm px-3 py-1.5 rounded hover:bg-blue-700">
                    + Novo Médico
                </button>
            </div>

            <table class="w-full text-left border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200 text-gray-700 text-sm font-semibold border-b border-gray-300">
                        <th class="p-3 border border-gray-300 w-16 text-center">ID</th>
                        <th class="p-3 border border-gray-300">Nome do Profissional</th>
                        <th class="p-3 border border-gray-300 w-48">CRM / Registro</th>
                        <th class="p-3 border border-gray-300 w-64">Especialidade</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-200">
                    @foreach($medicos as $medico)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border border-gray-300 text-center font-mono">{{ $medico->id }}</td>
                            <td class="p-3 border border-gray-300 font-medium text-gray-800">{{ $medico->nome }}</td>
                            <td class="p-3 border border-gray-300">{{ $medico->crm }}</td>
                            <td class="p-3 border border-gray-300">
                                <span class="bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded text-xs font-semibold border border-blue-200">
                                    {{ $medico->especialidade }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>