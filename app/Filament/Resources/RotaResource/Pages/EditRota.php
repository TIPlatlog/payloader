<?php

namespace App\Filament\Resources\RotaResource\Pages;

use App\Filament\Resources\RotaResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRota extends EditRecord
{
    protected static string $resource = RotaResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
