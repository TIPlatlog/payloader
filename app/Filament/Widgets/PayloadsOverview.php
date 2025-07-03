<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget; // <-- MUDE ISSO AQUI
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Payload; // Certifique-se de importar o modelo correto
use Carbon\Carbon;

class PayloadsOverview extends BaseWidget // <-- E ISSO AQUI
{
    protected static ?int $sort = 1; // Ordem no dashboard

    protected function getStats(): array
    {
        $oneHourAgo = Carbon::now()->subHour();
        $payloadsCount = Payload::where('created_at', '>=', $oneHourAgo)->count();

        return [
            Stat::make('Payloads Recebidos (Última Hora)', $payloadsCount)
                ->description('Total de payloads na última hora')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
        ];
    }
}