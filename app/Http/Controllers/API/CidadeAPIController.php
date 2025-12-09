<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cidade;
use Illuminate\Http\Request;

class CidadeAPIController extends Controller
{
    public function cidades(string $uf) {

        $cidades = Cidade::where('uf', $uf)->orderBy('nome', 'asc')->get();
        return response()->json(['data' => $cidades]);
        
    }
}
