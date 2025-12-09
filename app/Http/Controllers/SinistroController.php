<?php

namespace App\Http\Controllers;

use App\Http\Requests\SinistroRequest;
use App\Models\Cadastro;
use App\Models\Sinistro;
use App\Models\Veiculo;
use App\Services\Flash;
use App\Services\Moeda;
use Exception;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;

class SinistroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Sinistro::query();

        if ($query) $query->where('situacao', 'LIKE', "%{$search}%");

        $items = $query->paginate(50);

        $table = $this->table($items);

        return view('list', [
            'page' => 'sinistro',
            'title' => 'Sinistro',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('sinistro.create'), 'legend' => 'Adicionar']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $cadastros = Cadastro::where('fornecedor', false)->count();
        $veiculo = Veiculo::count();

        if($cadastros == 0 || $veiculo == 0) {
            return redirect()->back()->with('error','Ainda não há Associado ou veículo cadastrado para a realização do sinistro.');
        }

        return view('store', [
            'page' => 'sinistro',
            'title' => 'Adicionar Sinistro',
            'action' => route('sinistro.store'),
            'inputs' => $this->form()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SinistroRequest $request)
    {
        try{
            $data = $request->validated();
            $data['valor_sinistro'] = Moeda::BrToUSD($request->valor_sinistro);
            Sinistro::create($data);

            return redirect()->route('sinistro')->with('success','Sinistro cadastrado!');
        } catch(Exception $e) {
            return redirect()->back()->with('error','Sinistro não cadastrado: '.$e->getMessage())->withInput();
        }
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Sinistro::find($id);
        if (!$item) return redirect()->route('sinistro')->widh('erro', 'Sinistro não encontrado');

        $nome = $item->cadastro->nome;

        return view('store', [
            'page' => 'veiculo',
            'title' => 'Editar Sinistro - '.$nome,
            'action' => route('sinistro.update', ['id' => $item->id]),
            'inputs' => $this->form($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SinistroRequest $request, string $id)
    {
        $item = Sinistro::find($id);

        if (!$item) return redirect()->route("sinistro");

        $data = $request->validated();
        $data['valor_sinistro'] = Moeda::BrToUSD($request->valor_sinistro); 
        $item->update($data);
        return redirect()->route('sinistro')->with('success', 'Sinistro atualizado com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Sinistro::find($id);
        if ($item) {
            $item->delete();
        }

        return redirect()->route('sinistro')->with('success', 'Sinistro excluído com sucesso');
    }

    private function table($registers)
    {

        $legends = ['Associado', 'Situacao', 'Data Sinistro',];
        $list = [];
        foreach ($registers as $k => $v) {

            $list[$k] = [
                'cadastro_id' => $registers[$k]->cadastro->nome,
                'situacao' => $v['situacao'],
                'data_sinistro' => Date('d/m/Y', strtotime($v['data_sinistro'])),
                'btns' => [
                    ['link' => route('sinistro.edit', ['id' => $v['id']]), 'legend' => '✏️'],
                    ['link' => route('sinistro.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],

                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = Sinistro::find($id);

        $cadastros = Cadastro::where('fornecedor', false)->orderBy('nome','asc')->get();
        $cadastroOptions = [];
        foreach($cadastros as $k => $v) {
            $cadastroOptions[$k]['legend'] = $v['nome'];
            $cadastroOptions[$k]['value'] = $v['id'];
        }

        $fornecedores = Cadastro::where('fornecedor', true)->orderBy('nome','asc')->get();
        $fornecedoresOption = [];
        foreach($fornecedores as $k => $v) {
            $fornecedoresOption[$k]['legend'] = $v['nome'];
            $fornecedoresOption[$k]['value'] = $v['id'];
        }

        $veiculos = Veiculo::orderBy('placa', 'asc')->get();
        $veiculosOptions = [];
        foreach($veiculos as $k => $v) {
            $veiculosOptions[$k]['legend'] = $v['placa'];
            $veiculosOptions[$k]['value'] = $v['id'];

        }
        

        $inputs = [
            [
                'type' => 'select',
                'id' => 'cadastro_id',
                'name' => 'cadastro_id',
                'title' => 'Associado',
                'placeholder' => '',
                'required' => true,
                'value' => $item['cadastro_id'] ?? old('cadastro_id'),
                'options' => $cadastroOptions
            ],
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
                'type' => 'text',
                'id' => 'valor_sinistro',
                'name' => 'valor_sinistro',
                'title' => 'Valor Sinistro',
                'placeholder' => '',
                'required' => true,
                'value' => isset($item['valor_sinistro']) ? Moeda::USDToBr($item['valor_sinistro']) : old('valor_sinistro'),
                'params' => 'class=moeda'
            ],
            [
                'type' => 'select',
                'id' => 'situacao',
                'name' => 'situacao',
                'title' => 'Situação',
                'placeholder' => '',
                'required' => true,
                'value' => $item['situacao'] ?? old('situacao'),
                'options' => [
                    ['legend' => 'QUITADA', 'value' => 'QUITADA'],
                    ['legend' => 'PENDENTE', 'value' => 'PENDENTE']
                ]
            ],
            [
                'type' => 'date',
                'id' => 'data_sinistro',
                'name' => 'data_sinistro',
                'title' => 'Data Sinistro',
                'placeholder' => '',
                'required' => true,
                'value' => $item['data_sinistro'] ?? old('data_sinistro')
            ],
            [
                'type' => 'select',
                'id' => 'fornecedor_id',
                'name' => 'fornecedor_id',
                'title' => 'Forncedor',
                'placeholder' => '',
                'required' => true,
                'value' => $item['fornecedor_id'] ?? old('fornecedor_id'),
                'options' => $fornecedoresOption
            ],
            [
                'type' => 'text',
                'id' => 'nome_motorista',
                'name' => 'nome_motorista',
                'title' => 'Nome Motorista',
                'placeholder' => '',
                'required' => true,
                'value' => $item['nome_motorista'] ?? old('nome_motorista'),
            ],
            [
                'type' => 'textarea',
                'id' => 'obs',
                'name' => 'obs',
                'title' => 'OBS',
                'placeholder' => '',
                'required' => false,
                'value' => $item['obs'] ?? old('obs'),
            ],

        ];

        return $inputs;
    }
}
