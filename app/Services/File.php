<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class File {
    public function put(string $file) {
        $url = Storage::put('public', $file);
        $f = explode('/',$url);
        $f = end($f);
        dd($url);
        return $file;
    }
}