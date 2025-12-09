<?php

namespace App\Services;

class Cota {

    /**
     * Calcula a cota pelo valor total de Veículos e implementos
     * 
     * 
     */

    public static function pegarCota(float $valorTotal):float {
        $cota = 25000;
        return ceil($valorTotal / $cota);
    }
}

