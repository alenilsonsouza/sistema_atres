<?php

namespace App\Services;

class Moeda {
    public static function USDToBr(float $number, $withRS = false):string {

        $v =  number_format($number, 2, ',','.');
        if($withRS) $v = 'R$ '.$v;
        return $v;
    }

    public static function BrToUSD(string $text):float {
        $t = str_replace('.','', $text);
        $newV = str_replace(',','.', $t);
        return floatval($newV);
    }
}


