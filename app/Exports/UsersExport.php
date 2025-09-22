<?php

namespace App\Exports;

use App\Models\User;
use pxlrbt\FilamentExcel\Columns\Column;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use Illuminate\Support\Collection;

class UserExporter extends ExcelExport
{
    public function getColumns(): array
    {
        return [
            Column::make('name')->heading('Nome'),
            Column::make('email')->heading('Email'),
            Column::make('roles')->formatStateUsing(fn ($state) => $state->pluck('name')->implode(', '))->heading('Acesso'),
            Column::make('updated_at')->heading('Atualizado em'),
            Column::make('created_at')->heading('Criado em'),
        ];
    }

    public function with(Collection $records): Collection
    {
        // Garante que a relação 'roles' seja carregada antes da exportação
        return $records->load('roles');
    }
}