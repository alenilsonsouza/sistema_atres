<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class Flash {
    public static function set(string $text) {
        Session::put('flash', $text);
    }

    public static function get():string {
        $text= '';
        if(Session::has('flash')){
            $text = Session::get('flash');
            Session::forget('flash');
        }
        return $text;
    }
}