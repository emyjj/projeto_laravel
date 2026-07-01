<x-app-layout>

    <div class="bg-white border-b border-gray-200 py-6 px-8 mb-8 shadow-sm">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800">
                Olá, Bem-vindo ao Sistema Médico!
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Painel administrativo de gerenciamento de clínicas.
            </p>
        </div>
    </div>


    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-gray-300 rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4 border-b pb-2">
                Acesso Rápido
            </h3>
            
            <p class="text-gray-600 text-sm mb-6">
                Selecione uma das opções abaixo para gerenciar os registros do sistema:
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <a href="{{ route('medicos.index') }}" class="block p-4 border border-blue-200 hover:border-blue-400 bg-blue-50 hover:bg-blue-100 rounded-lg transition text-center">
                    <span class="block text-blue-700 font-bold text-lg">Gerenciar Médicos</span>
                    <span class="text-xs text-blue-500 block mt-1">Cadastrar e listar corpo clínico</span>
                </a>


                <a href="{{ route('pacientes.index') }}" class="block p-4 border border-green-200 hover:border-green-400 bg-green-50 hover:bg-green-100 rounded-lg transition text-center">
                    <span class="block text-green-700 font-bold text-lg">Gerenciar Pacientes</span>
                    <span class="text-xs text-green-500 block mt-1">Cadastrar e listar pacientes</span>
                </a>

                <a href="{{ route('consultas.index') }}" class="block p-4 border border-purple-200 hover:border-purple-400 bg-purple-50 hover:bg-purple-100 rounded-lg transition text-center">
                    <span class="block text-purple-700 font-bold text-lg">Gerenciar Consultas</span>
                    <span class="text-xs text-purple-500 block mt-1">Visualizar e alterar agendamentos</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>