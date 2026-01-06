<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/admin');
});


Route::get('/documentos/download/{filename}', function ($filename) {
    
    // Medida de segurança: verifica se o arquivo realmente existe no disco configurado
    // e previne ataques de "directory traversal" (ex: ../../.env)
    if (!Storage::disk('coletores')->exists($filename) || str_contains($filename, '..')) {
        abort(404, 'Arquivo não encontrado.');
    }

    // Retorna a resposta de download
    return Storage::disk('coletores')->download($filename);

})->name('documentos.download');



Route::get('/termos/manutencao/download/{filename}', function ($filename) {
    
    // Validação de segurança básica para evitar travessia de diretório
    if (str_contains($filename, '..') || str_contains($filename, '/')) {
        abort(404, 'Nome de arquivo inválido.');
    }

    $disk = Storage::disk('manutencao');

    if (!$disk->exists($filename)) {
        abort(404, 'Arquivo não encontrado.');
    }

    return $disk->download($filename);

})->name('termos.manutencao.download');