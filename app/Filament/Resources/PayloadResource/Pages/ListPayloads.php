<?php

namespace App\Filament\Resources\PayloadResource\Pages;

use App\Filament\Resources\PayloadResource;
use Filament\Pages\Actions;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Pages\ListRecords;

class ListPayloads extends ListRecords
{
    protected static string $resource = PayloadResource::class;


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
