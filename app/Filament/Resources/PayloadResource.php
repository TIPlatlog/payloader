<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PayloadResource\Pages;
use App\Models\Payload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Http;

class PayloadResource extends Resource
{
    protected static ?string $model = Payload::class;
    protected static ?string $navigationIcon = 'heroicon-o-cloud-upload';
    protected static ?string $modelLabel = 'Payload';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Textarea::make('json_data')
                ->label('Dados JSON')
                ->required()
                ->columnSpanFull()
                ->rows(10),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('loja')
                    ->sortable()
                    ->searchable()
                    ->toggleable()
                    ->limit(30)
                    ->tooltip(fn (TextColumn $column): ?string =>
                        strlen($column->getState()) > 30 ? $column->getState() : null
                    ),

                TextColumn::make('data_de_insercao')
                    ->label('Data de Inserção')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                // Filtro por loja com busca e seleção múltipla
                Tables\Filters\SelectFilter::make('loja')
                    ->label('Filtrar por Loja')
                    ->multiple()
                    ->searchable()
                    ->options(Payload::query()->pluck('loja', 'loja')->toArray()),

                // Filtro por data específica
                Tables\Filters\Filter::make('data_de_insercao')
                    ->form([
                        DatePicker::make('data_inicial')->label('Data Inicial')->displayFormat('d/m/Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['data_inicial'] ?? null, function (Builder $query, $date) {
                            $query->whereDate('data_de_insercao', '=', $date);
                        });
                    })
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('enviar_api')
                    ->label('Enviar para API')
                    ->icon('heroicon-o-cloud-upload')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Enviar para API')
                    ->modalSubheading('Tem certeza que deseja enviar este payload para a API?')
                    ->action(fn (Payload $record) => self::enviarParaApi($record)),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Excluir Selecionados')->requiresConfirmation(),
            ])
            ->defaultSort('data_de_insercao', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayloads::route('/'),
            'create' => Pages\CreatePayload::route('/create'),
            'edit' => Pages\EditPayload::route('/{record}/edit'),
        ];
    }
}
