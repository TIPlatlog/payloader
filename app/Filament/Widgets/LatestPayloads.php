<?php

namespace App\Filament\Widgets;

use App\Models\Payload;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestPayloads extends BaseWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Lojas dos Últimos 10 Payloads';

    protected static ?int $sort = 2; // Ordem do widget no painel

    protected static ?string $maxHeight = '400px';

    protected int | string | array $columnSpan =1; // Ocupa a largura total

    /**
     * Define a consulta ao banco de dados para buscar os dados.
     */
    protected function getTableQuery(): Builder
    {
        // Busca os 10 payloads mais recentes, ordenados pela data de inserção.
        return Payload::query()
            ->latest('data_de_insercao') // Equivalente a ->orderBy('data_de_insercao', 'desc')
            ->limit(10);
    }

    /**
     * Define as colunas que serão exibidas na tabela.
     */
    protected function getTableColumns(): array
    {
        return [
            // Coluna para o nome da loja.
            // IMPORTANTE: Este código assume que seu modelo `Payload` tem uma relação
            // chamada `loja` e que o modelo `Loja` tem um atributo `nome`.
            // Se o nome da loja estiver direto na tabela de payload (ex: campo 'nome_loja'),
            // altere para: Tables\Columns\TextColumn::make('nome_loja')
            Tables\Columns\TextColumn::make('loja')
                ->label('Loja'),

            // Coluna para a data e hora do recebimento do payload.
            Tables\Columns\TextColumn::make('data_de_insercao')
                ->label('Data de Recebimento')
                ->dateTime('d/m/Y H:i:s') // Formata a data para melhor leitura
                ->sortable(),
        ];
    }

    /**
     * Desativa a paginação, já que sempre exibimos apenas 10 itens.
     */
    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }
}
