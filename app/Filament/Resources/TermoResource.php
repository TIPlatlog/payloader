<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TermoResource\Pages;
use App\Filament\Resources\TermoResource\RelationManagers;
use App\Models\Termo;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;


class TermoResource extends Resource
{
    protected static ?string $model = Termo::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
             TextInput::make('nome'),
             TextInput::make('maquina')->label('Maquina'),
             TextInput::make('patrimonio')->label('Patrimonio'),
             TextInput::make('setor')->label('Setor'),
            
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('nome')->searchable(),
                TextColumn::make('termo_gerado')->label('Termo Gerado')->datetime('d/m/Y')->sortable(),
                TextColumn::make('maquina')->label('Maquina')->searchable(),
                TextColumn::make('patrimonio')->label('Patrimonio')->searchable(),
                TextColumn::make('setor')->label('Setor'),
                TextColumn::make('assinado_digitalmente')->label('Assinado Digitalmente')->searchable()
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
                ExportBulkAction::make('Exportar')->label('Exportar'),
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
            'index' => Pages\ListTermos::route('/'),
            'create' => Pages\CreateTermo::route('/create'),
            'edit' => Pages\EditTermo::route('/{record}/edit'),
        ];
    }    
}
