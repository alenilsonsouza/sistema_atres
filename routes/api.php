<?php

use App\Http\Controllers\API\CidadeAPIController;
use App\Http\Controllers\API\VeiculoAPIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('ping', function() {
    return 'pong';
});

Route::get('veiculo/valor/{id}', [VeiculoAPIController::class, 'valorVeiculo']);
Route::get('cidades/{uf}', [CidadeAPIController::class, 'cidades']);
