<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Boas-vindas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6 border border-gray-200">
                <h1 class="text-2xl font-bold text-gray-800">Olá, {{ Auth::user()->name }}!</h1>
                <p class="text-gray-600 text-sm mt-1">Bem-vindo ao Painel Administrativo do Sistema Médico. Veja o resumo da clínica hoje.</p>
            </div>

            <!-- Grade de Cartões de Estatísticas -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; margin-bottom: 32px;">
                
                <!-- Card Médicos -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-gray-400 tracking-wider">Total de Médicos</span>
                        <h3 class="text-3xl font-black text-blue-600 mt-2">{{ $totalMedicos }}</h3>
                    </div>
                    <p class="text-xs text-gray-500 mt-4">Profissionais cadastrados</p>
                </div>

                <!-- Card Pacientes -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-gray-400 tracking-wider">Pacientes Atendidos</span>
                        <h3 class="text-3xl font-black text-purple-600 mt-2">{{ $totalPacientes }}</h3>
                    </div>
                    <p class="text-xs text-gray-500 mt-4">Clientes no prontuário</p>
                </div>

                <!-- Card Consultas Ativas -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-gray-400 tracking-wider">Consultas Agendadas</span>
                        <h3 class="text-3xl font-black text-amber-500 mt-2">{{ $consultasAgendadas }}</h3>
                    </div>
                    <p class="text-xs text-gray-500 mt-4 font-semibold text-amber-600">Aguardando atendimento</p>
                </div>

                <!-- Card Consultas Concluídas -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-gray-400 tracking-wider">Consultas Encerradas</span>
                        <h3 class="text-3xl font-black text-green-600 mt-2">{{ $consultasEncerradas }}</h3>
                    </div>
                    <p class="text-xs text-gray-500 mt-4">Histórico finalizado</p>
                </div>

            </div>

            <!-- Seção de Atalhos Rápidos -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">Acesso Rápido ao Sistema</h3>
                
                <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-top: 16px;">
                    <a href="{{ route('consultas.index') }}" style="background-color: #2563eb; color: white; font-weight: bold; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-size: 14px; text-align: center; inline-size: 200px;">
                         Gerenciar Agenda
                    </a>
                    
                    <a href="/medicos" style="background-color: #4b5563; color: white; font-weight: bold; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-size: 14px; text-align: center; inline-size: 200px;">
                         Cadastrar Médicos
                    </a>

                    <a href="/pacientes" style="background-color: #4b5563; color: white; font-weight: bold; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-size: 14px; text-align: center; inline-size: 200px;">
                         Cadastrar Pacientes
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>