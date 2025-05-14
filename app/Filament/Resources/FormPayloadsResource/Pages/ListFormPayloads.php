<?php

namespace App\Filament\Resources\FormPayloadsResource\Pages;

use App\Filament\Resources\FormPayloadsResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFormPayloads extends ListRecords
{
    protected static string $resource = FormPayloadsResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
