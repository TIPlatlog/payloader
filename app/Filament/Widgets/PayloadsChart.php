<?php

namespace App\Filament\Widgets;

use Filament\Widgets\LineChartWidget;
use App\Models\Formulario; // Certifique-se de que este � o caminho correto para o seu modelo
use Carbon\Carbon; // Importe a classe Carbon para manipula��o de datas

class PayloadsChart extends LineChartWidget
{
    protected static ?string $heading = 'Status dos Formularios (ultimos 7 Dias)';

    // Opcional: Define a ordem do widget no dashboard. Menor n�mero = mais acima.
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $labels = []; // Para as datas no eixo X
        $dataDentroPadrao = []; // Para a contagem de "Dentro do Padr�o"
        $dataForaPadrao = []; // Para a contagem de "Fora do Padr�o"

        // Loop para coletar dados dos �ltimos 7 dias
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('D, M d'); // Ex: "Qui, Jul 03"

            // Contagem para "Dentro do Padr�o"
            $countDentro = Formulario::where('estatus', 'Dentro do Padrão')
                                     ->whereDate('data_entrega', $date) // Ou 'updated_at', dependendo da sua necessidade
                                     ->count();
            $dataDentroPadrao[] = $countDentro;

            // Contagem para "Fora do Padr�o" (agrupando os diferentes tipos)
            $countFora = Formulario::where(function ($query) {
                                        $query->where('estatus', 'Fora do Padrão Congelado')
                                              ->orWhere('estatus', 'Fora do Padrão Resfriado')
                                              ->orWhere('estatus', 'Fora do Padrão ambos');
                                    })
                                    ->whereDate('data_entrega', $date) // Ou 'updated_at'
                                    ->count();
            $dataForaPadrao[] = $countFora;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Dentro do Padrão',
                    'data' => $dataDentroPadrao,
                    'borderColor' => '#10B981', // Tailwind green-500
                    'backgroundColor' => 'rgba(16, 185, 129, 0.2)', // Levemente transparente
                    'fill' => true,
                    'tension' => 0.4, // Suaviza a linha do gr�fico
                ],
                [
                    'label' => 'Fora do Padrão',
                    'data' => $dataForaPadrao,
                    'borderColor' => '#EF4444', // Tailwind red-500
                    'backgroundColor' => 'rgba(239, 68, 68, 0.2)', // Levemente transparente
                    'fill' => true,
                    'tension' => 0.4, // Suaviza a linha do gr�fico
                ],
            ],
            'labels' => $labels,
        ];
    }

    // Opcional: Configura��es adicionais para o gr�fico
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
                        'precision' => 0, // Garante que o eixo Y mostre n�meros inteiros
                    ],
                ],
            ],
        ];
    }
}