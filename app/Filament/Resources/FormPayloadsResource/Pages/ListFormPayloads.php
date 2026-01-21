<?php

namespace App\Filament\Resources\FormPayloadsResource\Pages;

use App\Filament\Resources\FormPayloadsResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Actions;
use Illuminate\Database\Eloquent\Builder;

class ListFormPayloads extends ListRecords
{
    protected static string $resource = FormPayloadsResource::class;

    protected function getTableQuery(): Builder
    {
        // OTIMIZAÇÃO: Seleciona apenas o necessário para a tabela
        // O json_data NÃO será baixado nesta página, economizando memória.
        return parent::getTableQuery()
            ->select([
                'id', 
                'loja', 
                'data_de_insercao',
                // Se sua tabela ordena por created_at por padrão, inclua ele aqui também:
                // 'created_at' 
            ]);
    }


    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}