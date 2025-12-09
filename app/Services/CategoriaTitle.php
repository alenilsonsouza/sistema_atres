<?php 

namespace App\Services;

class CategoriaTitle {
    public static function text(string $text):string {

        switch($text) {
            case 'TAXA_ADMINISTRATIVA':
                return 'Taxa Administrativa';
            case 'ASSISTENCIA_24H':
                return 'Assistência 24H';
            case 'RASTREADOR':
                return 'Rastreador';
            case 'PLANO_ODONTOLOGICO':
                return 'Plano Odonto';
            case 'PLANO_SAUDE':
                return 'Plano de Saúde';
            case 'PLANO_TELEFONICO':
                return 'Plano de Telefone';
            case 'SEGURO_VIDA':
                return 'Seguro de Vida';
            default:
                return 'Nenhum título Definido!';
        }
    }
}