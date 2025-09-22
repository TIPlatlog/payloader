<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



Route::post('/pod',[MainController::class,'storePod']);
Route::post('/formulario',[MainController::class,'form']);
Route::get('/get-formulario/{id}',[MainController::class,'getForm']);
Route::get('/get-form-payloads/{loja}/{date}',[MainController::class,'getFormPayloads']);
Route::post('/debug',[MainController::class,'debug']);