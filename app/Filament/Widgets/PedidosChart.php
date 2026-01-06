<?php

namespace App\Filament\Widgets;

use App\Models\Pedido;
use Carbon\Carbon;
use Filament\Widgets\BarChartWidget;
use Illuminate\Support\Facades\DB;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class PedidosChart extends BarChartWidget
{
    use HasWidgetShield;
    protected static ?string $heading = 'Pedidos nos Últimos 3 Meses';
    protected static ?string $maxHeight = '400px';
    protected static ?int $sort = 6;
    protected function getData(): array
    {
        Carbon::setLocale(config('app.locale', 'pt_BR'));

        $startDate = Carbon::now()->subMonths(2)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        // Expressão para converter a string 'dd/mm/YYYY' em uma data real no SQL.
        $dateConversionExpression = "STR_TO_DATE(data_entrega, '%d/%m/%Y')";

        $pedidos = Pedido::query()
            ->select(
                // Agrupamos pelo formato 'YYYY-MM' após a conversão.
                DB::raw("DATE_FORMAT({$dateConversionExpression}, '%Y-%m') as mes_ano"),
                DB::raw('COUNT(*) as total')
            )
            // **CORREÇÃO DEFINITIVA: Adicionado `IS NOT NULL`**
            // Esta é a verificação crucial. Garante que qualquer valor em `data_entrega` que
            // falhe a conversão para uma data válida (ex: '00/00/0000', '32/10/2025', texto aleatório)
            // seja completamente ignorado ANTES de tentar aplicar o filtro de intervalo.
            ->whereRaw("{$dateConversionExpression} IS NOT NULL AND {$dateConversionExpression} BETWEEN ? AND ?", [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d')
            ])
            // O filtro REGEX é mantido como uma otimização, filtrando formatos obviamente errados primeiro.
            ->where('data_entrega', 'REGEXP', '^[0-3][0-9]/[0-1][0-9]/[0-9]{4}$')
            // Usamos a expressão completa no GROUP BY e ORDER BY para máxima compatibilidade.
            ->groupBy(DB::raw("DATE_FORMAT({$dateConversionExpression}, '%Y-%m')"))
            ->orderBy(DB::raw("DATE_FORMAT({$dateConversionExpression}, '%Y-%m')"), 'asc')
            ->get()
            ->keyBy('mes_ano');

        $labels = [];
        $data = [];
        $currentDate = $startDate->clone();

        while ($currentDate <= $endDate) {
            $monthYear = $currentDate->format('Y-m');
            $labels[] = $currentDate->translatedFormat('M/y');
            $data[] = $pedidos->get($monthYear)->total ?? 0;
            $currentDate->addMonth();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total de Pedidos',
                    'data' => $data,
                    'backgroundColor' => '#4c51bf',
                    'borderColor' => '#3b82f6',
                ],
            ],
            'labels' => $labels,
        ];
    }
}

