<?php

namespace App\Filament\Resources\FormularioResource\Pages;

use App\Filament\Resources\FormularioResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFormulario extends EditRecord
{
    protected static string $resource = FormularioResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
