<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContratoImplementoRequest;
use App\Models\Cadastro;
use App\Models\Contrato;
use App\Models\ContratoImplemento;
use App\Models\Veiculo;
use App\Services\Cota;
use App\Services\Date;
use App\Services\Flash;
use App\Services\Moeda;
use App\Services\ValorConjunto;
use Exception;
use Illuminate\Http\Request;

class ContratoImplementoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $contrato_id, Request $request)
    {
        $search = $request->search;

        $query = ContratoImplemento::query();

        if ($query) $query->where('data_saida', 'LIKE', "%{$search}%");

        $items = $query->where('contrato_id', $contrato_id)->paginate(50);
       
        $table = $this->table($items);

        $contrato = Contrato::find($contrato_id);
        if(!$contrato) {
            return redirect()->back()->with('error', 'Contrato não encontrado.');
        }
       
        $valor_conjunto = ValorConjunto::pegarValorConjunto($contrato_id);
        $contrato['data_contrato'] = Date::formatDate($contrato['data_contrato']);
        $contrato['data_saida'] = Date::formatDate($contrato['data_saida']);
        $contrato['valor_adesao'] = Moeda::USDToBr($contrato['valor_adesao'], true);
        $contrato['valor_conjunto'] = Moeda::USDToBr($valor_conjunto, true);
        $contrato['cotas'] = Cota::pegarCota($valor_conjunto);
        $contrato['categoria'] = $contrato->veiculo->categoria->nome;
        $contrato['veiculo_valor_venda'] = Moeda::USDToBr($contrato->veiculo->valor_venda, true);

        return view('listImplementos', [
            'page' => 'contratos',
            'title' => 'Implementos do Contrato',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'contrato' => $contrato,
            'flash' => Flash::get(),
            'bt' => ['link' => route('contratoimplemento.create', ['contrato_id' => $contrato_id]), 'legend' => 'Adicionar Implemento']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $contrato_id)
    {
        $cadastros = Cadastro::where('fornecedor', false)->count();
        $veiculo = Veiculo::count();

        $contrato = Contrato::find($contrato_id);

        //dd($contrato);

        if ($cadastros == 0 || $veiculo == 0) {
            return redirect()->back()->with('error', 'Ainda não há Associado ou veículo cadastrado para a realização do contrato.');
        }

        return view('store', [
            'page' => 'contratos',
            'title' => 'Adicionar Implemento ao Contrato '.$contrato->cadastro->nome.' - '.$contrato->veiculo->placa,
            'action' => route('contratoimplemento.store'),
            'inputs' => $this->form(NULL, $contrato_id)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContratoImplementoRequest $request)
    {
        try {

            $data = $request->validated();
            $data['taxa_admin'] = (bool)$data['taxa_admin'];
            $data['valor_adesao'] = Moeda::BrToUSD($data['valor_adesao']);
            ContratoImplemento::create($data);
            return redirect()->route('contratoimplemento',[ 'contrato_id' => $data['contrato_id']])->with('success', 'Implemento adicionado!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Implemento não adicionado: ' . $e->getMessage())->withInput();
        }
    }

    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = ContratoImplemento::find($id);
        if (!$item) return redirect()->route('contratoimplemento')->with('error', 'Implemento não encontrado');

        $nome = $item->contrato->cadastro->nome;
        $veiculo = $item->veiculo->placa;

        return view('store', [
            'page' => 'contratos',
            'title' => 'Editar Implmento ao Contrato - ' . $nome . ' - ' . $veiculo,
            'action' => route('contratoimplemento.update', ['id' => $item->id]),
            'inputs' => $this->form($id, $item->contrato_id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContratoImplementoRequest $request, string $id)
    {
        $item = ContratoImplemento::find($id);

        if (!$item) return redirect()->route("contratoimplemento", ['contrato_id' => $item->contrato_id])->with('error', 'Implemento não encontrado');

        try {
            $data = $request->validated();
            $data['taxa_admin'] = (bool)$data['taxa_admin'];
            $data['valor_adesao'] = Moeda::BrToUSD($data['valor_adesao']);
            $item->update($data);
            return redirect()->route('contratoimplemento', [ 'contrato_id' => $item->contrato_id])->with('success', 'Implemento atualizado!');
        } catch (Exception  $e) {
            return redirect()->back()->with('error', 'Implemento não atualizado: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = ContratoImplemento::find($id);
        if ($item) {
            $item->delete();
        }

        return redirect()->route('contratoimplemento')->with('success', 'Implemento removido!');
    }

    private function table($registers)
    {

        //dd($registers);

        $legends = ['Associado','Veículo', 'Valor da Adesão',];
        $list = [];
        foreach ($registers as $k => $v) {

            $veiculo = $registers[$k]->veiculo->placa.'<br>'.
            $registers[$k]->veiculo->marca_model.'<br>'.
            Moeda::USDToBr($registers[$k]->veiculo->valor_venda,true).'<br>'.
            $registers[$k]->veiculo->categoria->nome;

            $list[$k] = [
                'cadastro_id' => $registers[$k]->contrato->cadastro->nome,
                'veiculo_id' => $veiculo,
                'valor_adesao' => Moeda::USDToBr($v['valor_adesao'], true),
                'btns' => [
                    ['link' => route('contratoimplemento.edit', ['id' => $v['id']]), 'legend' => '✏️'],
                    ['link' => route('contratoimplemento.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],
                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL, $contrato_id = NULL)
    {

        $item = ContratoImplemento::find($id);

        $cadastros = Cadastro::where('fornecedor', false)->orderBy('nome', 'asc')->get();
        $cadastroOptions = [
            ['legend' => '(Selecione)', 'value' => '']
        ];
        foreach ($cadastros as $k => $v) {
            $cadastroOptions[$k+1]['legend'] = $v['nome'];
            $cadastroOptions[$k+1]['value'] = $v['id'];
        }

        $veiculos = Veiculo::orderBy('placa', 'asc')->get();
        $veiculosOptions = [
            ['legend' => '(SELECIONE)', 'value' => '']
        ];
        foreach ($veiculos as $k => $v) {
            $veiculosOptions[$k+1]['legend'] = $v['placa'];
            $veiculosOptions[$k+1]['value'] = $v['id'];
        }

        $inputs = [
            [
                'type' => 'select',
                'id' => 'veiculo_id',
                'name' => 'veiculo_id',
                'title' => 'Veículo',
                'placeholder' => '',
                'required' => true,
                'value' => $item['veiculo_id'] ?? old('veiculo_id'),
                'options' => $veiculosOptions
            ],
            [
                'type' => 'select',
                'id' => 'taxa_admin',
                'name' => 'taxa_admin',
                'title' => 'Cobrar Taxa Adm?',
                'placeholder' => '',
                'required' => true,
                'value' => $item['taxa_admin'] ?? old('taxa_admin'),
                'options' => [
                    ['legend' => 'Não', 'value' => 0],
                    ['legend' => 'Sim', 'value' => 1],
                ]
            ],
            [
                'type' => 'text',
                'id' => 'valor_adesao',
                'name' => 'valor_adesao',
                'title' => 'Valor Adesão',
                'placeholder' => '',
                'required' => true,
                'value' => isset($item['valor_adesao']) ? Moeda::USDToBr($item['valor_adesao']) : old('valor_adesao'),
                'params' => 'class=moeda'
            ],
            [
                'type' => 'date',
                'id' => 'data_implemento',
                'name' => 'data_implemento',
                'title' => 'Data Implemento',
                'placeholder' => '',
                'required' => true,
                'value' => $item['data_implemento'] ?? old('data_implemento'),
            ],
            [
                'type' => 'date',
                'id' => 'data_saida',
                'name' => 'data_saida',
                'title' => 'Data de Saída',
                'placeholder' => '',
                'required' => false,
                'value' => $item['data_saida'] ?? old('data_saida'),
            ],
            [
                'type' => 'hidden',
                'id' => 'contrato_id',
                'name' => 'contrato_id',
                'title' => '',
                'placeholder' => '',
                'required' => false,
                'value' => $contrato_id ?? $item['contrato_id'] ?? old('contrato_id'),
            ],

        ];

        return $inputs;
    }
}
