<?php

namespace App\Http\Controllers;

use App\Services\Flash;
use App\Services\Moeda;
use Illuminate\Http\Request;

class CadastroGeraisController extends Controller
{
    public function index() {


        // Conteúdo para a listagem na view com as suas rotas
        $items = [
            ['title' => 'Taxa Administrativa', 'route' => route('categorias',['tipo' => 'TAXA_ADMINISTRATIVA'])],
            ['title' => 'Assistência 24h', 'route' => route('categorias',['tipo' => 'ASSISTENCIA_24H'])],
            ['title' => 'Rastreador', 'route' => route('categorias',['tipo' => 'RASTREADOR'])],
            ['title' => 'Tipos de Despesas', 'route' => route('tipodepesasreceitas', ['tipo' => 'DESPESA'])],
            ['title' => 'Tipos de Receitas', 'route' => route('tipodepesasreceitas', ['tipo' => 'RECEITA'])],
            ['title' => 'Plano Odontológico', 'route' => route('categorias',['tipo' => 'PLANO_ODONTOLOGICO'])],
            ['title' => 'Plano de Saúde', 'route' => route('categorias',['tipo' => 'PLANO_SAUDE'])],
            ['title' => 'Plano de Telefone', 'route' => route('categorias',['tipo' => 'PLANO_TELEFONICO'])],
            ['title' => 'Seguro de Vida', 'route' => route('categorias',['tipo' => 'SEGURO_VIDA'])],
            ['title' => 'Estados', 'route' => route('estado')],
            ['title' => 'Cidades', 'route' => route('cidade')],
            ['title' => 'Cartaz Aniversários', 'route' => route('cartazaniversario')],
        ];

        return view('cadastrosGerais', [
            'page' => 'cadastros',
            'title' => 'Cadastros Gerais',
            'items' => $items,
            'flash' => Flash::get(),

        ]);
    }
}
