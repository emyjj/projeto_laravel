<x-app-layout>
    <div class="bg-gray-100 border-b border-gray-200 py-4 px-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800">
            SISTEMA MÉDICO - GERENCIAMENTO DE PACIENTES
        </h2>
    </div>

    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-6" style="display: block;">
        
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded shadow-sm" style="margin-bottom: 16px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white border border-gray-300 rounded shadow-sm p-6 mb-6" style="margin-bottom: 24px;">
            <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">Cadastrar Novo Paciente</h3>
            
            <form action="{{ route('pacientes.store') }}" method="POST">
                @csrf
                
                <div class="mb-4" style="margin-bottom: 16px;">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nome do Paciente</label>
                    <input type="text" name="nome" value="{{ old('nome') }}" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Ex: Carlos Oliveira" required>
                    @error('nome')
                        <span class="text-red-600 text-xs mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4" style="margin-bottom: 16px;">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">CPF</label>
                    <input type="text" name="cpf" value="{{ old('cpf') }}" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Ex: 123.456.789-00" required>
                    @error('cpf')
                        <span class="text-red-600 text-xs mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4" style="margin-bottom: 16px;">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Telefone</label>
                    <input type="text" name="telefone" value="{{ old('telefone') }}" class="w-full border border-gray-300 rounded p-2 text-sm" placeholder="Ex: (11) 98765-4321" required>
                    @error('telefone')
                        <span class="text-red-600 text-xs mt-1 block font-semibold">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded shadow-sm">
                    Salvar Paciente
                </button>
            </form>
        </div>

        <div class="bg-white border border-gray-300 rounded shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">Pacientes Cadastrados</h3>
            
            <table class="w-full text-left border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200 text-gray-700 text-sm font-semibold border-b border-gray-300">
                        <th class="p-3 border border-gray-300 w-16 text-center">ID</th>
                        <th class="p-3 border border-gray-300">Nome</th>
                        <th class="p-3 border border-gray-300">CPF</th>
                        <th class="p-3 border border-gray-300">Telefone</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-200">
                    @forelse($pacientes as $paciente)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border border-gray-300 text-center font-mono">{{ $paciente->id }}</td>
                            <td class="p-3 border border-gray-300 font-medium text-gray-800">{{ $paciente->nome }}</td>
                            <td class="p-3 border border-gray-300">{{ $paciente->cpf }}</td>
                            <td class="p-3 border border-gray-300">{{ $paciente->telefone }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 border border-gray-300 text-center text-gray-400 italic">
                                Nenhum paciente cadastrado no sistema.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>