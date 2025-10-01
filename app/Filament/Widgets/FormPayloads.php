<?php

namespace App\Filament\Widgets;

use App\Models\Payload;
use Carbon\Carbon;
use Filament\Widgets\LineChartWidget;

class FormPayloads2 extends LineChartWidget
{
    protected static ?string $heading = 'Payloads Recebidos na Última Hora';

    protected function getData(): array
    {
        $payloads = Payload::where('data_de_insercao', '>=', Carbon::now()->subHour())->get()->paginate(20);

        // Agrupa os payloads em intervalos de 10 minutos
        $payloadsPerMinute = $payloads->groupBy(function ($payload) {
            return Carbon::parse($payload->data_de_insercao)->format('H:i');
        });

        $labels = [];
        $data = [];
        $now = Carbon::now();

        // Loop pelos últimos 60 minutos em intervalos de 10 minutos
        for ($i = 5; $i >= 0; $i--) {
            $time = $now->copy()->subMinutes($i * 10);
            $formattedTime = $time->format('H:i');
            
            // Pega os 10 minutos anteriores para agrupar corretamente
            $intervalCounts = 0;
            for ($j = 0; $j < 10; $j++) {
                $minuteKey = $time->copy()->subMinutes($j)->format('H:i');
                if (isset($payloadsPerMinute[$minuteKey])) {
                    $intervalCounts += $payloadsPerMinute[$minuteKey]->count();
                }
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
                ],
            ],
            'labels' => $labels,
        ];
    }
}
