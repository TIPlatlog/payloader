<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormularioResource\Pages;
use App\Models\Formulario;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;

class FormularioResource extends Resource
{
    protected static ?string $model = Formulario::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    public static function form(Form $form): Form
    {
        return $form->schema([
            // Adicione os campos do formulário aqui
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('form_id')->label('ID')->sortable(),
                 TextColumn::make('data_entrega')->DateTime('d/m/Y H:i')->label('Data do Formulário')->sortable(),
                 TextColumn::make('hora_form')->label('Hora do formulario'),
                  BadgeColumn::make('estatus')->sortable()->searchable()
                    ->colors([
                   'success' => fn($state) => $state === 'Dentro do padrão',
                   'danger' => fn($state) => $state === 'Fora do padrão (ambos)'||$state==='Fora do padrão resfriado'||$state==='Fora do padrão congelado',
                ]),
		TextColumn::make('codigo_rota')->label('Codigo da rota')->searchable(),
		TextColumn::make('cliente')->label('Cliente')->searchable(),
                TextColumn::make('cliente_deseja_medir_temp')->label('Cliente deseja medir Temp'),
                TextColumn::make('motivo_nao_afericao')->label('Justificativa'),
                TextColumn::make('temp_cong')->label('Temp Congelado'),
                TextColumn::make('temp_resfr')->label('Temp Resfriado')->searchable(),
                TextColumn::make('temp_bau_cong')->label('Bau Congelado'),
                TextColumn::make('temp_bau_resfr')->label('Bau Resfriado'),
                TextColumn::make('caminhao_limpo')->label('Carro Limpo'),
                TextColumn::make('comportamento_adequado')->label('Comportamento Adequado'),
                TextColumn::make('equipe_uniformizada')->label('Equipe Uniformizada'),
                TextColumn::make('equipe_possui_equipa')->label('Equipe Possui Equipamento'),
                TextColumn::make('nome_responsavel')->label('Responsável')->searchable(),
               
                   
               
            ])
            ->filters([
                Filter::make('cliente')->form([
                \Filament\Forms\Components\Select::make('cliente')
                ->label('Cliente')
                ->options(fn() => \App\Models\Formulario::query()
                    ->distinct()
                    ->pluck('cliente', 'cliente') // Seleciona os clientes únicos
                    ->toArray()
                )
                ->searchable(),
            ])
               ->query(function (Builder $query, array $data): Builder {
            return $query->when($data['cliente'] ?? null, function (Builder $query, $cliente) {
                $query->where('cliente', $cliente);
            });
        }),Filter::make('Rota')->form([
           \Filament\Forms\Components\Select::make('codigo_rota')
          ->label('Código da Rota') // Corrigido a chamada do método
           ->options(fn() => \App\Models\Formulario::query()
            ->distinct()
            ->pluck('codigo_rota', 'codigo_rota')
            ->toArray()
        )
            ->searchable(),
                 ])->query(function (Builder $query, array $data): Builder {
                  return $query->when($data['codigo_rota'] ?? null, function (Builder $query, $codigo_rota) {
                   $query->where('codigo_rota', $codigo_rota);
             });
        }),
                Filter::make('Estatus')->form([
                    \Filament\Forms\Components\Select::make('estatus')
                        ->label('Estatus')
                        ->options([
                            'Dentro do padrão' => 'Dentro do padrão',
                            'Fora do padrão (ambos)' => 'Fora do padrão (ambos)',
                            'Fora do padrão resfriado' => 'Fora do padrão resfriado',
                            'Fora do padrão congelado' => 'Fora do padrão congelado',
                        ])
                        ->searchable(),
                ])->query(function (Builder $query, array $data): Builder {
                    return $query->when($data['estatus'] ?? null, function (Builder $query, $estatus) {
                        $query->where('estatus', $estatus);
                    });
                }),

                Filter::make('data_entrega')
                    ->form([
                        DatePicker::make('data_inicial')
                            ->label('Data Inicial')
                            ->displayFormat('d/m/Y'),
                        DatePicker::make('data_final')
                            ->label('Data Final')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['data_inicial'] ?? null, function (Builder $query, $date) {
                                $query->whereDate('data_entrega', '>=', $date);
                            })
                            ->when($data['data_final'] ?? null, function (Builder $query, $date) {
                                $query->whereDate('data_entrega', '<=', $date);
                            });
                    }),

		 Tables\Filters\Filter::make('BK')->label('BK')->query( fn(Builder $query)=>$query->where('cliente','like','BK%')),
		Tables\Filters\Filter::make('PP')->label('PP')->query( fn(Builder $query)=>$query->where('cliente','like','PP%'))											

            ])
            ->actions([])
            ->bulkActions([
                ExportBulkAction::make()
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Relacionamentos
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFormularios::route('/'),
            'create' => Pages\CreateFormulario::route('/create'),
            'edit' => Pages\EditFormulario::route('/{record}/edit'),
        ];
    }
}
