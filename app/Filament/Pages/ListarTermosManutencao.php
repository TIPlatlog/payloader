<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Livewire\WithPagination;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class ListarTermosManutencao extends Page
{
    use HasPageShield; 
    use WithPagination;

    protected static ?string $navigationIcon = 'heroicon-o-folder'; // Ícone diferente
    protected static string $view = 'filament.pages.listar-termos-manutencao'; // Novo caminho da view
    protected static ?string $navigationGroup = 'Gestão de Documentos';
    protected static ?string $title = 'Termos de Responsabilidade Manutenção';
    protected static ?string $navigationLabel = 'Termos Responsabilidade Manutenção'; // Novo Label

    public string $search = '';

    // Reseta a paginação quando o usuário digita na busca
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // Propriedade computada para buscar, filtrar e paginar os arquivos
    public function getFilesProperty(): LengthAwarePaginator
    {
        // --- ALTERAÇÃO PRINCIPAL ---
        // Altera do disco 'coletores' para o novo disco 'manutencao'
        // (Você deve configurar este disco em config/filesystems.php)
        $disk = Storage::disk('manutencao');
        // -------------------------

        $allFiles = collect($disk->files());

        // Mapeia os arquivos para uma coleção estruturada
        $mappedFiles = $allFiles->map(function ($file) use ($disk) {
            return (object) [
                'name'          => basename($file),
                'basename'      => basename($file),
                'size'          => number_format($disk->size($file) / 1024, 2) . ' KB',
                'last_modified' => Carbon::createFromTimestamp($disk->lastModified($file)),
            ];
        });

        // Filtra os resultados se houver um termo de busca
        $filteredFiles = $this->search
            ? $mappedFiles->filter(fn ($file) => str_contains(strtolower($file->name), strtolower($this->search)))
            : $mappedFiles;
        
        // Ordena do mais novo para o mais antigo
        $sortedFiles = $filteredFiles->sortByDesc('last_modified');

        // Pagina manualmente a coleção final
        $perPage = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentPageItems = $sortedFiles->slice(($currentPage - 1) * $perPage, $perPage)->values();
        
        return new LengthAwarePaginator(
            $currentPageItems,
            $sortedFiles->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url()]
        );
    }
}
