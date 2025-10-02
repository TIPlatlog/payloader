<?php

namespace App\Filament\Widgets;

use App\Models\Payload;
use Carbon\Carbon;
use Filament\Widgets\LineChartWidget;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class FormPayloads2 extends LineChartWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Payloads Recebidos na Última Hora';
    protected static ?int $sort = 3;

    // Em vez da propriedade estática (compatibilidade entre versões)
    public function getColumnSpan(): int | string | array
    {
        return 1; // 1 coluna (altere para 'full' ou 2 se quiser ocupar toda largura)
    }

    protected function getData(): array
    {
        $now = Carbon::now();

        $payloads = Payload::selectRaw("DATE_FORMAT(data_de_insercao, '%H:%i') as minute, COUNT(*) as total")
            ->where('data_de_insercao', '>=', $now->copy()->subHour())
            ->groupBy('minute')
            ->orderBy('minute')
            ->pluck('total', 'minute');

        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $time = $now->copy()->subMinutes($i * 10);
            $formattedTime = $time->format('H:i');

            $intervalCounts = 0;
            for ($j = 0; $j < 10; $j++) {
                $minuteKey = $time->copy()->subMinutes($j)->format('H:i');
                $intervalCounts += $payloads[$minuteKey] ?? 0;
            }

            $labels[] = $formattedTime;
            $data[] = $intervalCounts;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Payloads',
                    'data' => $data,
                    'borderColor' => 'rgb(75, 192, 192)',
                    'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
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
