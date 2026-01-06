<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormPayloadsResource\Pages;
use App\Filament\Resources\FormPayloadsResource\RelationManagers;
use App\Models\FormPayloads;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea; 
use Filament\Forms\Components\Button;
use Filament\Forms\Components\Select;


class FormPayloadsResource extends Resource
{
    protected static ?string $model = FormPayloads::class;

    protected static ?string $navigationIcon = 'heroicon-o-cloud-upload';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Textarea::make('json_data')
                    ->label('Dados JSON')
                    ->required()
                    ->columnSpan(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
		TextColumn::make('loja')->label('Loja')->searchable(),
		TextColumn::make('data_de_insercao')->label('Data')
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFormPayloads::route('/'),
            //'create' => Pages\CreateFormPayloads::route('/create'),
            //'edit' => Pages\EditFormPayloads::route('/{record}/edit'),
        ];
    }    
}
