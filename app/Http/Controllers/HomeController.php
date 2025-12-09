<?php

namespace App\Http\Controllers;

use App\Models\Cadastro;
use App\Models\Contrato;
use App\Models\ContratoImplemento;
use App\Models\ReceitaDespesa;
use App\Models\Sinistro;
use App\Models\Veiculo;
use App\Services\Date;
use App\Services\Flash;

class HomeController extends Controller
{
    public function index() {

        $associados = Cadastro::where('fornecedor', false)->count();
        $fornecedores = Cadastro::where('fornecedor', true)->count();
        $veiculos = Veiculo::count();
        $sinistro = Sinistro::count();
        $contratos = Contrato::count();
        $despesas = ReceitaDespesa::where('tipo', 'DESPESA')->count();
        $receitas = ReceitaDespesa::where('tipo', 'RECEITA')->count();
        
        // tOTAIS GERAIS DE REGITROS PRINCIPAIS
        $items = [
            ['title' => 'Associados ('.$associados.')', 'route' => route('associado')],
            ['title' => 'Contratos ('.$contratos.')', 'route' => route('contrato')],
            ['title' => 'Despesas ('.$despesas.')', 'route' => route('depesasreceitas', ['tipo' => 'DESPESA'])],
            ['title' => 'Fornecedores ('.$fornecedores.')', 'route' => route('fornecedor')],
            ['title' => 'Receitas ('.$receitas.')', 'route' => route('depesasreceitas', ['tipo' => 'RECEITA'])],
            ['title' => 'Sinistro ('.$sinistro.')', 'route' => route('sinistro')],
            ['title' => 'Veículos ('.$veiculos.')', 'route' => route('veiculo')],

        ];

        // INFORMAÇÕES TOTAIS DO MÊS ATUAL
        $mes = date('m');
        $ano = date('Y');

        $currentMonth = [
            ['title' => 'Associados', 'total' => Cadastro::whereMonth('created_at', $mes)->whereYear('created_at', $ano)->where('fornecedor', false)->count()],
            ['title' => 'Fornecedores', 'total' => Cadastro::whereMonth('created_at', $mes)->whereYear('created_at', $ano)->where('fornecedor', true)->count()],
            ['title' => 'Veículos', 'total' => Veiculo::whereMonth('created_at', $mes)->whereYear('created_at', $ano)->count()],
            ['title' => 'Sinistro', 'total' => Sinistro::whereMonth('created_at', $mes)->whereYear('created_at', $ano)->count()],
            ['title' => 'Contratos', 'total' => Contrato::whereMonth('created_at', $mes)->whereYear('created_at', $ano)->count()],
        ];
        $hoje = date('Y-m-d');
        $currentMonthTitle = 'Total em ' . Date::getMes($hoje) . ' de ' . $ano;

        // Ids dos veículos que foram vendidos no último mês
        $ids = Contrato::whereDate('data_saida','>=',date('Y-m-d'))->get()->pluck('veiculo_id')->toArray();
        $idsImpl = ContratoImplemento::whereDate('data_saida','>=',date('Y-m-d'))->get()->pluck('veiculo_id')->toArray();
        $ids = array_merge($ids, $idsImpl);
    
        
        // Veículos que foram vendidos no último mês
        $vistoriaVencidas = Veiculo::whereIn('id', $ids)->whereDate('data_vistoria','<',date('Y-m-d', strtotime('-1 year')))->get();

        foreach($vistoriaVencidas as $k => $v) {
            $vistoriaVencidas[$k]['nome'] = $v->placa.' - '.$v->cadastro->nome;
            $vistoriaVencidas[$k]['data_vistoria'] = Date::formatDate($v->data_vistoria);
        }
        //dd($vistoriaVencidas);
        
        return view('home', [
            'page' => 'home',
            'flash' => Flash::get(),
            'title' => 'Página Inicial',
            'items' => $items,
            'currentMonth' => $currentMonth,
            'currentMonthTitle' => $currentMonthTitle,
            'vistoriaVencidas' => $vistoriaVencidas,
        ]);
    }
}
