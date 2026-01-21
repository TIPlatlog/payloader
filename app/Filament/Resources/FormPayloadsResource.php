<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormPayloadsResource\Pages;
use App\Models\FormPayloads;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Textarea; 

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
        return [];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFormPayloads::route('/'),
            'edit' => Pages\EditFormPayloads::route('/{record}/edit'),
        ];
    }    
}