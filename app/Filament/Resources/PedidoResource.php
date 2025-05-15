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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;

class PedidoResource extends Resource
{
    protected static ?string $model = Pedido::class;

    protected static ?string $navigationIcon ='heroicon-o-clipboard-list';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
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
                'success'=> fn($state)=>$state==='Aprovado',
                'warning'=>fn($state)=>$state==='Parcial',
                'danger'=>fn($state)=>$state==='Rejeitado',
                ]),
              TextColumn::make('data_entrega')->label('Data')->Date('d/m/Y'),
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
                Tables\Filters\Filter::make('Aprovado')->query( fn(Builder $query)=>$query->where('estatus','Aprovado')),
                 Tables\Filters\Filter::make('Rejeitado')->query( fn(Builder $query)=>$query->orwhere('estatus','Rejeitado')),
                 Tables\Filters\Filter::make('Parcial')->query( fn(Builder $query)=>$query->orwhere('estatus','Parcial')),
                 Tables\Filters\Filter::make('Pendente')->query( fn(Builder $query)=>$query->orwhere('estatus','Pendente')),
                 Tables\Filters\Filter::make('criado_em')
                ->form([
                    DatePicker::make('data_inicial')
                        ->label('Data da Entrega')
                        ->displayFormat('d/m/Y'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['data_inicial'] ?? null, function (Builder $query, $date) {
                            $query->whereDate('data_entrega', '=', $date);
                        });
                }),


            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('visualizar itens'),
            ])
            ->bulkActions([
                //Tables\Actions\DeleteBulkAction::make(),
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
