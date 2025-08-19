<?php

namespace App\Filament\Resources\TermoResource\Pages;

use App\Filament\Resources\TermoResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTermos extends ListRecords
{
    protected static string $resource = TermoResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
