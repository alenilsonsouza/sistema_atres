<?php

namespace App\Services;

class Date {

    /**
     * Converte uma data para o formato DD/MM/YYYY
     * 
     * 
     * @param string $date
     * @return string
     */

    public static function formatDate(string $date) {
      
        $date = date('d/m/Y', strtotime($date));    
        return $date;
    }

    public static function getMes(string $date) {

        $mes = date('m', strtotime($date));

        switch ($mes) {
            case '01':
                return 'Janeiro';
            case '02':
                return 'Fevereiro';
            case '03':
                return 'Março';
            case '04':
                return 'Abril';
            case '05':
                return 'Maio';
            case '06':
                return 'Junho';
            case '07':
                return 'Julho';
            case '08':
                return 'Agosto';
            case '09':
                return 'Setembro';
            case '10':
                return 'Outubro';
            case '11':
                return 'Novembro';
            case '12':
                return 'Dezembro';
        }
    }
}