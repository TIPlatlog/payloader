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
use App\Exports\PedidoItemExport;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;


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
                TextColumn::make('cliente'),
                TextColumn::make('cod_pedido')->searchable(),
                TextColumn::make('nota_pedido'),
                BadgeColumn::make('estatus')->colors([
                    'success' => fn($state) => $state === 'Aprovado',
                    'warning' => fn($state) => $state === 'Parcial',
                    'danger' => fn($state) => $state === 'Rejeitado',
                ]),
                TextColumn::make('data_entrega')->label('Data')->date('d/m/Y'),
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
                Tables\Filters\Filter::make('Aprovado')->query(fn(Builder $query) => $query->where('estatus', 'Aprovado')),
                Tables\Filters\Filter::make('Rejeitado')->query(fn(Builder $query) => $query->where('estatus', 'Rejeitado')),
                Tables\Filters\Filter::make('Parcial')->query(fn(Builder $query) => $query->where('estatus', 'Parcial')),
                Tables\Filters\Filter::make('Pendente')->query(fn(Builder $query) => $query->where('estatus', 'Pendente')),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Visualizar Itens'),
            ])
            ->bulkActions([
                BulkAction::make('Exportar Itens')
                    ->label('Exportar Itens')
                    ->icon('heroicon-o-download')
                    ->action(function (Collection $records) {
                        // Extraindo os IDs dos pedidos selecionados para a exportação
                        $pedidoIds = $records->pluck('id')->toArray();

                        // Verificando se há pedidos selecionados
                        if (empty($pedidoIds)) {
                            throw new \Exception("Nenhum pedido selecionado para exportação.");
                        }

                        // Realizando o download da planilha de itens
                        return Excel::download(new PedidoItemsExport($pedidoIds), 'items_pedidos.xlsx');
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
