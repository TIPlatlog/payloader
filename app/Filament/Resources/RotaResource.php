<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RotaResource\Pages;
use App\Models\Rota;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;


class RotaResource extends Resource
{
    protected static ?string $model = Rota::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('rota_id')
                ->label('ID da Rota')
                ->sortable(),
            TextColumn::make('nome_motorista')
                ->label('Motorista')
                ->sortable()
                ->searchable(),
	   TextColumn::make('placa_vel')->label('Placa do Veiculo')->searchable(),
            TextColumn::make('nome_fantasia')->label('Cliente')->searchable(),
             TextColumn::make('codigo_rota')->label('Codigo da Rota')->searchable(),
             TextColumn::make('data_planejada')->label('Data Planejada')->date('d/m/Y'),
             TextColumn::make('eta')
                ->label('ETA Aprovada')->dateTime('H:i'),
             TextColumn::make('chegada_visitaD')->label('Chegada (D)')->date('d/m/Y'),
             TextColumn::make('chegada_visitaH')->label('Chegada (H)')->dateTime('H:i'),
             TextColumn::make('responsavel_receb')->label('Responsavel pelo Recebimento')->searchable(),
            BadgeColumn::make('status')
                ->getStateUsing(function (Rota $record) {
 $eta = strtotime($record->eta);
                    $chegada = strtotime($record->chegada_visitaH);
		    $data_planejada =strtotime($record->data_planejada);
		    $chegada_visitaD= strtotime($record->chegada_visitaD);
                    $diferenca_dia= $data_planejada - $chegada_visitaD;
                    $diferenca = $eta - $chegada;

                    // Definir On Time ou Off Time com base na diferença
                    return $diferenca >= 0 && $diferenca_dia >=0 ? 'ON TIME' : 'OFF TIME';
                })
                ->colors([
                    'success' => fn($state) => $state === 'ON TIME',
                    'danger' => fn($state) => $state === 'OFF TIME',
                ])
                ->visible(fn() => auth()->user()->hasRole(['super admin','Controle de Fretes'])),
            Tables\Columns\TextColumn::make('criado_em')->label('Criado em')->dateTime('d/m/Y H:i')->sortable(),
        ])
        ->filters([
            Filter::make('criado_em')
                ->form([
                    DatePicker::make('data_inicial')
                        ->label('Data Inicial')
                        ->displayFormat('d/m/Y'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['data_inicial'] ?? null, function (Builder $query, $date) {
                            $query->whereDate('criado_em', '=', $date);
                        });
                }),
        ])
        ->actions([])
        ->bulkActions([Tables\Actions\DeleteBulkAction::make(),
                        ExportBulkAction::make()
    ]);
}


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRotas::route('/'),
        ];
    }
}
