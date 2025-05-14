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
                    ->limit(30),

                TextColumn::make('data_de_insercao')
                    ->label('Data de Inserção')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('loja')
                    ->label('Filtrar por Loja')
                    ->multiple()
                    ->searchable()
                    ->options(self::getLojasOptions()),

                Tables\Filters\Filter::make('data_de_insercao')
                    ->form([
                        DatePicker::make('data_inicial')->label('Data Inicial')->displayFormat('d/m/Y'),
                        DatePicker::make('data_final')->label('Data Final')->displayFormat('d/m/Y'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['data_inicial'], fn ($q, $date) => $q->where('data_de_insercao', '>=', $date))
                        ->when($data['data_final'], fn ($q, $date) => $q->where('data_de_insercao', '<=', $date))
                    )
                    ->indicateUsing(function (array $data): ?string {
                        if (!$data['data_inicial'] && !$data['data_final']) return null;

                        $labels = [];
                        if ($data['data_inicial']) $labels[] = 'a partir de ' . $data['data_inicial'];
                        if ($data['data_final']) $labels[] = 'até ' . $data['data_final'];

                        return 'Filtrado por data: ' . implode(' ', $labels);
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Excluir Selecionados')->requiresConfirmation(),
            ])
            ->defaultSort('data_de_insercao', 'desc');
    }

    protected static function getLojasOptions(): array
    {
        return Payload::query()
            ->select('loja')
            ->distinct()
            ->orderBy('loja')
            ->pluck('loja', 'loja')
            ->toArray();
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
