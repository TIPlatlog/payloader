<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget; // <-- MUDE ISSO AQUI
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\FormPayload; // Certifique-se de importar o modelo correto
use Carbon\Carbon;

class FormPayloadsOverview extends BaseWidget // <-- E ISSO AQUI
{
    protected static ?int $sort = 2; // Ordem no dashboard

    protected function getStats(): array
    {
        $oneHourAgo = Carbon::now()->subHour();
        $formPayloadsCount = FormPayload::where('created_at', '>=', $oneHourAgo)->count();

        return [
            Stat::make('FormPayloads Recebidos (Última Hora)', $formPayloadsCount)
                ->description('Total de form payloads na última hora')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),
        ];
    }
}