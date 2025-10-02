<?php

namespace App\Filament\Widgets;

use Filament\Widgets\LineChartWidget;
use App\Models\Formulario;
use Carbon\Carbon;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class PayloadsChart extends LineChartWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Status dos Formularios (ultimos 7 Dias)';
    protected static ?int $sort = 3;

    public function getColumnSpan(): int | string | array
    {
        return 1;
    }

    protected function getData(): array
    {
        $labels = [];
        $dataDentroPadrao = [];
        $dataForaPadrao = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('D, M d');

            $countDentro = Formulario::where('estatus', 'Dentro do Padrão')
                                     ->whereDate('data_entrega', $date)
                                     ->count();
            $dataDentroPadrao[] = $countDentro;

            $countFora = Formulario::where(function ($query) {
                                        $query->where('estatus', 'Fora do Padrão Congelado')
                                              ->orWhere('estatus', 'Fora do Padrão Resfriado')
                                              ->orWhere('estatus', 'Fora do Padrão ambos');
                                    })
                                    ->whereDate('data_entrega', $date)
                                    ->count();
            $dataForaPadrao[] = $countFora;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Dentro do Padrão',
                    'data' => $dataDentroPadrao,
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.2)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Fora do Padrão',
                    'data' => $dataForaPadrao,
                    'borderColor' => '#EF4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.2)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
