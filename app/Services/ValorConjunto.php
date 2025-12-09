<?php

namespace App\Services;

use App\Models\Contrato;
use App\Models\ContratoImplemento;
use App\Models\Veiculo;

class ValorConjunto {

    /**
     * Calcula o valor total de conjunto de veículos
     * 
     * 
     * @param int $veiculo_id
     * @return float
     */

    public static function pegarValorConjunto(int $contrato_id) {

        $ids = [];
        
        $contrato = Contrato::find($contrato_id);
        $veiculo = Veiculo::find($contrato->veiculo_id);
        $ids[] = $veiculo->id;

        
        $implementos = ContratoImplemento::where('contrato_id', $contrato_id)->get();

        foreach ($implementos as $k => $v) {
            $ids[] = $v->veiculo_id;
        }

        

        $veiculos = Veiculo::whereIn('id', $ids)->get();
        //dd($veiculos);
        $valorConjunto = 0;

        foreach ($veiculos as $k => $v) {
            $valorConjunto += $v->valor_venda;
        }

        return $valorConjunto;
    }
}