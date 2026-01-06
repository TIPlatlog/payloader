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
                TextColumn::make('rota_id')->label('ID da Rota')->sortable(),
                TextColumn::make('nome_motorista')->label('Motorista')->sortable()->searchable(),
                TextColumn::make('nome_fantasia')->label('Cliente')->searchable(),
                TextColumn::make('codigo_rota')->label('Codigo da Rota')->searchable(),
                
                TextColumn::make('data_planejada')
                    ->label('Data Planejada')
                    ->formatStateUsing(function ($state) {
                        if (blank($state)) return null;
                        try {
                            return \Carbon\Carbon::createFromFormat('Y-m-d', $state)->format('d/m/Y');
                        } catch (\Exception $e) {
                            return $state;
                        }
                    }),
                
                TextColumn::make('eta')->label('ETA Aprovada')->dateTime('H:i'),

                TextColumn::make('chegada_visitaD')
                    ->label('Chegada (D)')
                    ->formatStateUsing(function ($state) {
                        if (blank($state)) return null;
                        try {
                            return \Carbon\Carbon::createFromFormat('Y-m-d', $state)->format('d/m/Y');
                        } catch (\Exception $e) {
                            return $state;
                        }
                    }),

                TextColumn::make('chegada_visitaH')->label('Chegada (H)')->dateTime('H:i'),
                TextColumn::make('responsavel_receb')->label('Responsavel pelo Recebimento')->searchable(),
                
                BadgeColumn::make('status')
                    ->getStateUsing(function (Rota $record) {
                        if (!$record->data_planejada || !$record->eta || !$record->chegada_visitaD || !$record->chegada_visitaH) {
                            return 'Pendente';
                        }
                        try {
                            // CORREÇÃO: Usando Carbon::parse() que é mais flexível
                            $planejado = \Carbon\Carbon::parse($record->data_planejada . ' ' . $record->eta);
                            $chegada = \Carbon\Carbon::parse($record->chegada_visitaD . ' ' . $record->chegada_visitaH);
                            
                            return $chegada->lte($planejado) ? 'ON TIME' : 'OFF TIME';
                        } catch (\Exception $e) {
                            return 'Data Inválida';
                        }
                    })
                    ->colors([
                        'success' => 'ON TIME', 'danger' => 'OFF TIME',
                        'warning' => 'Pendente', 'primary' => 'Data Inválida',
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
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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