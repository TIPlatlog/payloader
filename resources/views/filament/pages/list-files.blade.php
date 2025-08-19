<x-filament::page>

    {{-- Usamos a diretiva @can do Blade para verificar a permissão aqui --}}
    @can('page_ListFiles')

        {{-- O componente com a tabela só será carregado se o usuário tiver a permissão --}}
        @livewire('list-files-component')

    @else

        {{-- Se o usuário NÃO tiver a permissão, mostramos uma mensagem de erro clara --}}
        <div class="p-4 text-red-700 bg-red-100 border border-red-400 rounded-lg">
            <p class="font-bold">Acesso Negado</p>
            <p>Você não tem permissão para visualizar esta página.</p>
        </div>

    @endcan

</x-filament::page>