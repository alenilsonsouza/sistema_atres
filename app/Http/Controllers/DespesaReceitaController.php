<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceitaDespesaRequest;
use App\Models\Cadastro;
use App\Models\ReceitaDespesa;
use App\Models\TipoReceitaDespesa;
use App\Services\Date;
use App\Services\Flash;
use App\Services\Moeda;
use Illuminate\Http\Request;

class DespesaReceitaController extends Controller
{

    private function filters(Request $request)
    {

        $filters = [
            [
                'type' => 'text',
                'id' => 'cadastro_id',
                'name' => 'cadastro_id',
                'title' => 'Associado',
                'placeholder' => '',
                'required' => false,
                'value' => $item['cadastro_id'] ?? request('cadastro_id'),
            ],
            [
                'type' => 'text',
                'id' => 'valor_original',
                'name' => 'valor_original',
                'title' => 'Valor Original',
                'placeholder' => '',
                'required' => false,
                'value' => $item['valor_original'] ?? request('valor_original'),
            ],
            [
                'type' => 'date',
                'id' => 'data_vencimento',
                'name' => 'data_vencimento',
                'title' => 'Data de Vencimento',
                'placeholder' => '',
                'required' => false,
                'value' => $item['valor_original'] ?? request('data_vencimento'),
            ],
            [
                'type' => 'select',
                'id' => 'situacao',
                'name' => 'situacao',
                'title' => 'Situação',
                'placeholder' => '',
                'required' => false,
                'value' => $item['situacao'] ?? request('situacao'),
                'options' => [
                    ['legend' => 'Pendente', 'value' => 'PENDENTE'],
                    ['legend' => 'Quitada', 'value' => 'QUITADA'],
                    ['legend' => 'Cancelada', 'value' => 'CANCELADA'],
                ]
            ]
        ];

        return $filters;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $tipo)
    {
        $search = $request->search;

        //dd($request->all());

        $query = ReceitaDespesa::query();

        $allowedFilters = ['cadastro_id', 'valor_original', 'data_vencimento', 'situacao'];

        foreach ($allowedFilters as $filter) {
            $query->when($request->filled($filter), function ($q) use ($request, $filter) {
                return $q->where($filter, $request->input($filter));
            });
        }
    
        $items = $query->where('tipo', $tipo)->orderBy('id', 'desc')->paginate(50);

        $table = $this->table($items);

        $title = ($tipo == 'RECEITA') ? 'Receitas' : 'Despesas';
        return view('list', [
            'page' => $tipo == 'RECEITA' ? 'receitas' : 'despesas',
            'title' => $title,
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('depesasreceitas.create', ['tipo' => $tipo]), 'legend' => 'Adicionar'],
            'filters' => $this->filters($request, $tipo)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $tipo)
    {


        return view('store', [
            'page' => $tipo == 'RECEITA' ? 'receitas' : 'despesas',
            'title' => 'Adicionar ' . $tipo,
            'action' => route('depesasreceitas.store', ['tipo' => $tipo]),
            'inputs' => $this->form(NULL, $tipo)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReceitaDespesaRequest $request, string $tipo)
    {

        $data = $request->validated();

        $data['valor_original'] = Moeda::BrToUSD($request['valor_original']);
        $data['valor_recebido'] = Moeda::BrToUSD($request['valor_recebido']);
        $data['juros'] = Moeda::BrToUSD($request['juros']);
        $data['tipo'] = $tipo;

        //dd($data);

        ReceitaDespesa::create([
            'tipo_receita_despesa_id' => $data['tipo_receita_despesa_id'],
            'cadastro_id' => $data['cadastro_id'],
            'tipo' => $data['tipo'],
            'valor_original' => $data['valor_original'],
            'valor_recebido' => $data['valor_recebido'],
            'juros' => $data['juros'],
            'descricao' => $data['descricao'],
            'data_referencia' => $data['data_referencia'],
            'data_vencimento' => $data['data_vencimento'],
            'situacao' => $data['situacao'],
            'data_quitado' => $data['data_quitado'],
        ]);

        return redirect()->route('depesasreceitas', ['tipo' => $tipo]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id, string $tipo)
    {
        $item = ReceitaDespesa::find($id);
        if (!$item) return redirect()->route('depesasreceitas');

        return view('store', [
            'page' => $tipo == 'RECEITA' ? 'receitas' : 'despesas',
            'title' => 'Editar ' . $item->tipo . ' - ' . $item->cadastro->nome,
            'action' => route('depesasreceitas.update', ['id' => $item->id, 'tipo' => $tipo]),
            'inputs' => $this->form($id, $item->tipo)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReceitaDespesaRequest $request, string $id, string $tipo)
    {
        $item = ReceitaDespesa::find($id);

        if (!$item) return redirect()->route("depesasreceitas")->with('erro', "Item não encontrado");

        $data = $request->validated();

        $data['valor_original'] = Moeda::BrToUSD($request['valor_original']);
        $data['valor_recebido'] = Moeda::BrToUSD($request['valor_recebido']);
        $data['juros'] = Moeda::BrToUSD($request['juros']);
        $data['tipo'] = $tipo;

        $item->update($data);

        return redirect()->route('depesasreceitas', ['tipo' => $tipo])->with('success', 'Item atualizado com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = ReceitaDespesa::find($id);
        $tipo = $item->tipo;
        if ($item) {
            $item->delete();
        }

        return redirect()->route('depesasreceitas', ['tipo' => $tipo])->with('success', 'Item excluído com sucesso');
    }

    private function table($registers)
    {

        $legends = ['Tipo', 'Associada', 'Valores', 'Descrição', 'Datas', 'Situação'];
        $list = [];

        foreach ($registers as $k => $v) {

            $valores = 'Valor Original: ' . ($v['valor_original'] != '0' ? Moeda::USDToBr($v['valor_original'], true) : 'Sem valor');
            $valores .= '<br>Valor Recebido: ' . ($v['valor_recebido'] != '0' ? Moeda::USDToBr($v['valor_recebido'], true) : 'Sem valor');
            $valores .= '<br>Juros: ' . ($v['juros'] != '0' ? Moeda::USDToBr($v['juros'], true) : 'Sem valor');

            $datas = 'Data de Referência: ' . Date::formatDate($v['data_referencia']);
            $datas .= '<br>Data de Vencimento: ' . Date::formatDate($v['data_vencimento']);

            $list[$k] = [
                'tipo' => $registers[$k]->tipo_receita_despesa->nome,
                'associado' => $registers[$k]->cadastro->nome,
                'valores' => $valores,
                'descricao' => $v['descricao'],
                'datas' => $datas,
                'situacao' => $v['situacao'],
                'btns' => [
                    ['link' => route('depesasreceitas.edit', ['id' => $v['id'], 'tipo' => $v['tipo']]), 'legend' => '✏️'],
                    ['link' => route('depesasreceitas.destroy', ['id' => $v['id'],]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],
                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL, $tipo = 'RECEITA')
    {

        $item = ReceitaDespesa::find($id);

        // Tipo de Despesa ou Receita

        $tipos = TipoReceitaDespesa::where('tipo', $tipo)->get();
        $tiposOption = [];
        foreach ($tipos as $k => $v) {
            $tiposOption[$k]['legend'] = $v['nome'];
            $tiposOption[$k]['value'] = $v['id'];
        }

        $associados = Cadastro::where('fornecedor', false)->get();
        $associadosOption = [];
        foreach ($associados as $k => $v) {
            $associadosOption[$k]['legend'] = $v['nome'];
            $associadosOption[$k]['value'] = $v['id'];
        }

        $situacoesOption = [
            ['legend' => 'Pendente', 'value' => 'PENDENTE'],
            ['legend' => 'Quitada', 'value' => 'QUITADA'],
            ['legend' => 'Cancelada', 'value' => 'CANCELADA'],

        ];

        $inputs = [
            [
                'type' => 'select',
                'id' => 'tipo_receita_despesa_id',
                'name' => 'tipo_receita_despesa_id',
                'title' => 'Tipo',
                'placeholder' => '',
                'required' => true,
                'value' => $item['tipo_receita_despesa_id'] ?? old('tipo_receita_despesa_id'),
                'options' => $tiposOption
            ],
            [
                'type' => 'select',
                'id' => 'taxa_adm',
                'name' => 'cadastro_id',
                'title' => 'Associado',
                'placeholder' => '',
                'required' => true,
                'value' => $item['cadastro_id'] ?? old('cadastro_id'),
                'options' => $associadosOption
            ],
            [
                'type' => 'text',
                'id' => 'valor_original',
                'name' => 'valor_original',
                'title' => 'Valor Original',
                'placeholder' => '',
                'required' => true,
                'value' => isset($item['valor_original']) ? Moeda::USDToBr($item['valor_original']) : old('valor_original'),
                'params' => 'class=moeda'
            ],
            [
                'type' => 'text',
                'id' => 'valor_recebido',
                'name' => 'valor_recebido',
                'title' => 'Valor Recebido',
                'placeholder' => '',
                'required' => false,
                'value' => isset($item['valor_recebido']) ? Moeda::USDToBr($item['valor_recebido']) : old('valor_recebido'),
                'params' => 'class=moeda'
            ],
            [
                'type' => 'text',
                'id' => 'juros',
                'name' => 'juros',
                'title' => 'Juros',
                'placeholder' => '',
                'required' => false,
                'value' => isset($item['juros']) ? Moeda::USDToBr($item['juros']) : old('juros'),
                'params' => 'class=moeda'
            ],
            [
                'type' => 'textarea',
                'id' => 'descricao',
                'name' => 'descricao',
                'title' => 'Descrição',
                'placeholder' => '',
                'required' => false,
                'value' => $item['descricao'] ?? old('descricao'),
            ],
            [
                'type' => 'date',
                'id' => 'data_referencia',
                'name' => 'data_referencia',
                'title' => 'Data de Referência',
                'placeholder' => '',
                'required' => false,
                'value' => $item['data_referencia'] ?? old('data_referencia'),

            ],
            [
                'type' => 'date',
                'id' => 'data_vencimento',
                'name' => 'data_vencimento',
                'title' => 'Data de Vencimento',
                'placeholder' => '',
                'required' => true,
                'value' => $item['data_vencimento'] ?? old('data_vencimento'),

            ],
            [
                'type' => 'select',
                'id' => 'situacao',
                'name' => 'situacao',
                'title' => 'Situação',
                'placeholder' => '',
                'required' => true,
                'value' => $item['situacao'] ?? old('situacao'),
                'options' => $situacoesOption
            ],
            [
                'type' => 'date',
                'id' => 'data_quitado',
                'name' => 'data_quitado',
                'title' => 'Data Quitado',
                'placeholder' => '',
                'required' => false,
                'value' => $item['data_quitado'] ?? old('data_quitado'),

            ],

        ];

        return $inputs;
    }
}
