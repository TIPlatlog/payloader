<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PedidoResource\Pages;
use App\Filament\Resources\PedidoResource\RelationManagers;
use App\Models\Pedido;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Actions\BulkAction;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use App\Exports\PedidoItemsExport;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PedidoResource extends Resource
{
    protected static ?string $model = Pedido::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-list';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Aqui você pode adicionar campos de formulário, caso necessário
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pedido_id')->sortable(),
                TextColumn::make('cliente')->searchable(),
                TextColumn::make('cod_pedido')->searchable(),
                TextColumn::make('nota_pedido'),
                BadgeColumn::make('estatus')->colors([
                    'success' => fn($state) => $state === 'Aprovado',
                    'warning' => fn($state) => $state === 'Parcial',
                    'danger' => fn($state) => $state === 'Rejeitado',
                ]),
                TextColumn::make('data_entrega')
                    ->label('Data')
                    ->formatStateUsing(function ($state) {
                        try {
                            return Carbon::createFromFormat('d/m/Y', $state)->format('d/m/Y');
                        } catch (\Exception $e) {
                            return $state;
                        }
                    }),
            ])
            ->filters([
                Tables\Filters\Filter::make('Nome do Cliente')
                    ->form([
                        TextInput::make('nome_cliente')
                            ->label('Nome do Cliente')
                            ->placeholder('Digite o nome do cliente...')
                    ])
                    ->query(fn(Builder $query, array $data) =>
                        $query->when($data['nome_cliente'] ?? null, fn($query) => $query->where('cliente', 'like', "%{$data['nome_cliente']}%"))
                    ),
                SelectFilter::make('estatus')
                    ->options([
                        'Aprovado' => 'Aprovado',
                        'Parcial' => 'Parcial',
                        'Rejeitado' => 'Rejeitado',
                        'Pendente' => 'Pendente',
                    ])
                    ->multiple(),
                Filter::make('data_entrega')
                    ->form([
                        DatePicker::make('from')->label('Data Inicial'),
                        DatePicker::make('until')->label('Data Final'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when(
                            $data['from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('data_entrega', '>=', $date),
                        )
                        ->when(
                            $data['until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('data_entrega', '<=', $date),
                        )
                    )
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Visualizar Itens'),
            ])
            ->bulkActions([
                BulkAction::make('exportarItens')
                    ->label('Exportar Itens')
                    ->icon('heroicon-o-download')
                    ->action(function (Collection $records) {
                        $pedidoIds = $records->pluck('pedido_id')->toArray();
                        
                        Log::channel('exports')->info('Exportando itens dos pedidos: ' . implode(', ', $pedidoIds));
                        return \Maatwebsite\Excel\Facades\Excel::download(new PedidoItemsExport($pedidoIds), 'itens_pedidos.xlsx');
                    }),


                    
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ItemsrelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPedidos::route('/'),
            'create' => Pages\CreatePedido::route('/create'),
            'edit' => Pages\EditPedido::route('/{record}/edit'),
        ];
    }
}