<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Veiculo;
use Illuminate\Http\Request;

class VeiculoAPIController extends Controller
{
    public function ValorVeiculo(string $id) {
        $veiculo = Veiculo::find($id);
        if($veiculo) {
            return response()->json(['placa' => $veiculo->placa,'valor_venda' => $veiculo->valor_venda]);
        }
        return response()->json(['error' => 'Veículo não encontrado']);
    }
}
