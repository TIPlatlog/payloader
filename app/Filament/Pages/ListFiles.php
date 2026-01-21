<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;


class ListFiles extends Page
{
    use HasPageShield;

    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $title = 'Arquivos Assinados';
    protected static ?string $navigationLabel = 'Arquivos Assinados';
    protected static ?string $navigationGroup = 'Gestão de Documentos';
    
    // This points to the wrapper view below
    protected static string $view = 'filament.pages.list-files';

       public static function canAccess(): bool
     {
         return True;
     }


    

}