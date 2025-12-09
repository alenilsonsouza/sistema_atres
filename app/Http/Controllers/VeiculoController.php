<?php

namespace App\Http\Controllers;

use App\Http\Requests\VeiculoRequest;
use App\Models\Cadastro;
use App\Models\Categoria;
use App\Models\Estado;
use App\Models\Veiculo;
use App\Services\Flash;
use App\Services\Moeda;
use Exception;
use Illuminate\Http\Request;

class VeiculoController extends Controller
{
    private function filters(Request $request)
    {

        $filters = [
            [
                'type' => 'text',
                'id' => 'placa',
                'name' => 'placa',
                'title' => 'Placa',
                'placeholder' => '',
                'required' => false,
                'value' => $item['placa'] ?? request('placa'),
            ],
            [
                'type' => 'text',
                'id' => 'cidade',
                'name' => 'cidade',
                'title' => 'Cidade',
                'placeholder' => '',
                'required' => false,
                'value' => $item['cidade'] ?? request('cidade'),
            ],
            [
                'type' => 'text',
                'id' => 'renavan',
                'name' => 'renavan',
                'title' => 'Renavan',
                'placeholder' => '',
                'required' => false,
                'value' => $item['renavan'] ?? request('renavan'),
            ],
            [
                'type' => 'text',
                'id' => 'marca_model',
                'name' => 'marca_model',
                'title' => 'Marca Modelo',
                'placeholder' => '',
                'required' => false,
                'value' => $item['marca_model'] ?? request('marca_model'),
            ],
        ];

        return $filters;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $query = Veiculo::query();

        $allowedFilters = ['placa', 'cidade', 'renavan', 'marca_model'];

        foreach ($allowedFilters as $filter) {
            $query->when($request->filled($filter), function ($q) use ($request, $filter) {
                return $q->where($filter, $request->input($filter));
            });
        }

        $items = $query->paginate(50);

        $table = $this->table($items);

        return view('list', [
            'page' => 'veiculos',
            'title' => 'Veiculos',
            'flash' => Flash::get(),
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'bt' => ['link' => route('veiculo.create'), 'legend' => 'Adicionar'],
            'filters' => $this->filters($request)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        // VERIFICA SE EXISTE PELO MENOS UM ASSOCIADO CADASTRADO
        $total = Cadastro::where('fornecedor', false)->count();
        if ($total == 0) {
            return redirect()->route('veiculo')->with('erro', 'Ainda não há Associado Cadastrado!');
        }

        return view('store', [
            'page' => 'veiculos',
            'title' => 'Adicionar Veiculo',
            'action' => route('veiculo.store'),
            'inputs' => $this->form()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VeiculoRequest $request)
    {
        $v = Veiculo::where('placa', $request->placa)->first();
        if($v) {
            return redirect()->back()->with('error', 'Placa já cadastrada!')->withInput();
        }

        try {
            $data = $request->validated();
            $data['valor_venda'] = Moeda::BrToUSD($request->valor_venda);
            $data['placa'] = strtoupper($request->placa);
            $data['chassi'] = strtoupper($request->chassi);
            Veiculo::create($data);
            return redirect()->route('veiculo')->with('success', 'Veículo criado com sucesso!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Erro ao cadastrar veículo '.$e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Veiculo::find($id);
        if (!$item) return redirect()->route('veiculo');

        $nome = $item->cadastro->nome;

        return view('store', [
            'page' => 'veiculos',
            'title' => 'Editar Veiculo - ' . $item->placa . ' - ' . $nome,
            'action' => route('veiculo.update', ['id' => $item->id]),
            'inputs' => $this->form($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VeiculoRequest $request, string $id)
    {

        $item = Veiculo::find($id);

        if (!$item) return redirect()->route("veiculo");

        try{
            $data = $request->validated();
            $data['valor_venda'] = Moeda::BrToUSD($request->valor_venda);
            $data['placa'] = strtoupper($request->placa);
            $data['chassi'] = strtoupper($request->chassi);
            $item->update($data);
            return redirect()->route('veiculo')->with('success', 'Veículo atualizado');
        } catch(Exception $e){
            return redirect()->back()->with('error','Veículo não atualizado: '.$e->getMessage())->withInput();
        }        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Veiculo::find($id);
        if ($item) {
            $item->delete();
        }
        return redirect()->route('veiculo')->with('success', 'Veículo excluído com sucesso');
    }

    private function table($registers)
    {

        $legends = ['Associado', 'Placa', 'Marca/Modelo', 'Categoria'];
        $list = [];
        foreach ($registers as $k => $v) {

            $list[$k] = [
                'cadastro_id' => $registers[$k]->cadastro->nome,
                'placa' => $v['placa'],
                'marca_model' => $v['marca_model'],
                'categoria' => $registers[$k]->categoria->nome,
                'btns' => [
                    ['link' => route('veiculo.edit', ['id' => $v['id']]), 'legend' => '✏️'],
                    ['link' => route('veiculo.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],

                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = Veiculo::find($id);

        $cadastros = Cadastro::orderBy('nome', 'asc')->get();
        $cadastroOptions = [];
        foreach ($cadastros as $k => $v) {
            $cadastroOptions[$k]['legend'] = $v['nome'];
            $cadastroOptions[$k]['value'] = $v['id'];
        }

        $estados = Estado::all();
        $estadosOptions = [];

        foreach ($estados as $k => $v) {
            $estadosOptions[$k]['legend'] = $v['nome'];
            $estadosOptions[$k]['value'] = $v['uf'];
        }

        $categorias = Categoria::where('tipo','TAXA_ADMINISTRATIVA')->get();
        $categoriasOptions = [];
        foreach($categorias as $k => $v) {
            $categoriasOptions[$k]['legend'] = $v['nome'];
            $categoriasOptions[$k]['value'] = $v['id'];
        } 

        $categoriaRastreador = Categoria::where('tipo', 'RASTREADOR')->get();
        $rastreador[$k]['legend'] = 'NÃO';
        $rastreador[$k]['value'] = '';
        foreach ($categoriaRastreador as $k => $v) {
            $rastreador[$k + 1]['legend'] = $v['nome'];
            $rastreador[$k + 1]['value'] = $v['id'];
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
                'type' => 'text',
                'id' => 'placa',
                'name' => 'placa',
                'title' => 'Placa',
                'placeholder' => '',
                'required' => true,
                'value' => $item['placa'] ?? old('placa'),
                'params' => 'minlength=8 maxlength=8 class=maiuscula'
            ],
            [
                'type' => 'select',
                'id' => 'estado',
                'name' => 'estado',
                'title' => 'Estado',
                'placeholder' => '',
                'required' => true,
                'value' => $item['estado'] ?? old('estado'),
                'options' => $estadosOptions
            ],
            [
                'type' => 'text',
                'id' => 'cidade',
                'name' => 'cidade',
                'title' => 'Cidade:',
                'placeholder' => '',
                'required' => true,
                'value' => $item['cidade'] ?? old('cidade')
            ],
            [
                'type' => 'text',
                'id' => 'chassi',
                'name' => 'chassi',
                'title' => 'Chassi:',
                'placeholder' => '',
                'required' => true,
                'value' => $item['chassi'] ?? old('chassi'),
                'params' => 'maxlength=17 minlength=17 class=maiuscula'
            ],
            [
                'type' => 'text',
                'id' => 'renavan',
                'name' => 'renavan',
                'title' => 'Renavan:',
                'placeholder' => '',
                'required' => true,
                'value' => $item['renavan'] ?? old('renavan'),
                'params' => 'maxlength=11 minlength=11'
            ],
            [
                'type' => 'select',
                'id' => 'categoria_id',
                'name' => 'categoria_id',
                'title' => 'Categoria:',
                'placeholder' => '',
                'required' => true,
                'value' => $item['categoria_id'] ?? old('categoria_id'),
                'options' => $categoriasOptions
            ],
            [
                'type' => 'text',
                'id' => 'especie_tipo',
                'name' => 'especie_tipo',
                'title' => 'Espécie / Tipo:',
                'placeholder' => '',
                'required' => true,
                'value' => $item['especie_tipo'] ?? old('especie_tipo'),
            ],
            [
                'type' => 'text',
                'id' => 'marca_modell',
                'name' => 'marca_model',
                'title' => 'Marca / Modelo',
                'placeholder' => '',
                'required' => true,
                'value' => $item['marca_model'] ?? old('marca_model'),
            ],
            [
                'type' => 'text',
                'id' => 'ano_fabricacao',
                'name' => 'ano_fabricacao',
                'title' => 'Ano Fabricação',
                'placeholder' => '',
                'required' => true,
                'value' => $item['ano_fabricacao'] ?? old('ano_fabricacao'),
                'params' => 'maxlength=4'
                
            ],
            [
                'type' => 'text',
                'id' => 'ano_modelo',
                'name' => 'ano_modelo',
                'title' => 'Ano Modelo',
                'placeholder' => '',
                'required' => true,
                'value' => $item['ano_modelo'] ?? old('ano_modelo'),
                'params' => 'maxlength=4'
            ],
            [
                'type' => 'text',
                'id' => 'cor',
                'name' => 'cor',
                'title' => 'Cor',
                'placeholder' => '',
                'required' => true,
                'value' => $item['cor'] ?? old('cor'),
            ],
            [
                'type' => 'select',
                'id' => 'rastreador_id',
                'name' => 'rastreador_id',
                'title' => 'Rastreador',
                'placeholder' => '',
                'required' => false,
                'value' => $item['rastreador_id'] ?? old('rastreador_id'),
                'options' => $rastreador
            ],
            [
                'type' => 'text',
                'id' => 'valor_venda',
                'name' => 'valor_venda',
                'title' => 'Valor do Veículo',
                'placeholder' => '',
                'required' => true,
                'value' => isset($item['valor_venda']) ?Moeda::USDToBr($item['valor_venda']): old('valor_venda'),
                'params' => 'class=moeda'
            ],
            [
                'type' => 'date',
                'id' => 'data_vistoria',
                'name' => 'data_vistoria',
                'title' => 'Data Vistoria',
                'placeholder' => '',
                'required' => true,
                'value' => $item['data_vistoria'] ?? old('data_vistoria'),
            ],
            [
                'type' => 'textarea',
                'id' => 'observacoes',
                'name' => 'observacoes',
                'title' => 'Observações',
                'placeholder' => '',
                'required' => false,
                'value' => $item['observacoes'] ?? old('observacoes'),
            ],
        ];

        return $inputs;
    }
}
