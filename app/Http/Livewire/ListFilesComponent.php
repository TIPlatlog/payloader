<?php

namespace App\Http\Livewire;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class ListFilesComponent extends Component
{
    use WithPagination;

    public string $search = '';

    /**
     * This method is called by Livewire when a property is updated.
     * It resets the pagination to the first page whenever the user types in the search box.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * This is the main method that renders the component.
     * It contains all the logic to find, filter, and paginate the files.
     */
    public function render()
    {
        // 1. Access the correct storage disk
        $disk = Storage::disk('external_files');

        // 2. Get all files and map them into a structured collection
        $allFiles = collect($disk->allFiles())->map(function ($file) use ($disk) {
            return (object) [
                'name'          => pathinfo($file, PATHINFO_BASENAME),
                'url'           => $disk->url($file),
                'last_modified' => $disk->lastModified($file),
            ];
        });

        // 3. Filter the collection if a search term exists
        $filteredFiles = $this->search
            ? $allFiles->filter(fn ($file) => str_contains(strtolower($file->name), strtolower($this->search)))
            : $allFiles;
        
        // 4. Sort the results by the most recently modified
        $sortedFiles = $filteredFiles->sortByDesc('last_modified');

        // 5. Manually paginate the final collection
        $perPage = 15;
        $currentPage = Paginator::resolveCurrentPage('page');
        $currentPageItems = $sortedFiles->slice(($currentPage - 1) * $perPage, $perPage)->values();
        
        $paginatedFiles = new LengthAwarePaginator(
            items: $currentPageItems,
            total: $sortedFiles->count(),
            perPage: $perPage,
            currentPage: $currentPage,
            options: ['path' => Paginator::resolveCurrentPath(), 'pageName' => 'page']
        );
        
        // 6. Pass the paginated files to the view
        return view('livewire.list-files-component', [
            'files' => $paginatedFiles,
        ]);
    }
}