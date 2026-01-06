<x-filament::page>
    {{-- Seção de Filtros (sem ícone) --}}
    <div class="flex items-center justify-between mb-4">
        <div class="w-full max-w-xs">
            <input
                wire:model.live.debounce.500ms="search"
                type="search"
                placeholder="Buscar por nome do arquivo..."
                class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
            />
        </div>
    </div>

    {{-- Tabela com HTML e classes do Tailwind --}}
    <div class="bg-white rounded-xl shadow-sm dark:bg-gray-800">
        <div class="overflow-x-auto">
            <table class="w-full text-left divide-y divide-gray-200 table-auto dark:divide-gray-700">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-sm font-medium text-gray-500 uppercase dark:text-gray-400">Nome do Arquivo</th>
                        <th class="px-6 py-3 text-sm font-medium text-gray-500 uppercase dark:text-gray-400">Tamanho</th>
                        <th class="px-6 py-3 text-sm font-medium text-gray-500 uppercase dark:text-gray-400">Última Modificação</th>
                        <th class="px-6 py-3 text-sm font-medium text-gray-500 uppercase dark:text-gray-400 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($this->files as $file)
                        <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $file->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $file->size }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $file->last_modified->format('d/m/Y H:i:s') }}</td>
                            <td class="px-6 py-4 text-sm text-right">
                                
                                {{-- --- ALTERAÇÃO PRINCIPAL --- --}}
                                {{-- Altera a rota de download para a nova rota que você criará --}}
                                <x-filament::button
                                    tag="a"
                                    href="{{ route('termos.manutencao.download', ['filename' => $file->basename]) }}"
                                    target="_blank"
                                    size="sm"
                                >
                                    Baixar
                                </x-filament::button>
                                {{-- ------------------------- --}}

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Nenhum documento encontrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginação --}}
    <div class="mt-4">
        {{ $this->files->links() }}
    </div>
</x-filament::page>
