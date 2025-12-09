<?php

namespace App\Http\Controllers;

use App\Models\Configuracoes;
use App\Services\Flash;
use Illuminate\Http\Request;

class ConfiguracaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Configuracoes::query();

        if($query) $query->where('nome','LIKE',"%{$search}%");

        $items = $query->paginate(50);
        
        $table = $this->table($items);

        return view('list', [
            'page' => 'configuracoes',
            'title' => 'Configurações',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('configuracoes.create'), 'legend' => 'Adicionar']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('store',[
            'page' => 'configuracoes',
            'title' => 'Adicionar Configuração',
            'action' => route('configuracoes.store'),
            'inputs' => $this->form()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Configuracoes::create([
            'nome' => $request->nome,
            'valor' => $request->valor,
            'tipo' => $request->tipo
        ]);

        return redirect()->route('configuracoes')->with('success','Configuração cadastrada!');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Configuracoes::find($id);
        if(!$item) return redirect()->route('configuracoes')->with('erro', 'Configuração não encontrada');

        return view('store', [
            'page' => 'configuracoes',
            'title' => 'Editar Configurações - '.$item->nome,
            'action' => route('configuracoes.update', ['id' => $item->id]),
            'inputs' => $this->form($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = Configuracoes::find($id);

        if(!$item) return redirect()->route("configuracoes")->with('erro', "Configuração não encontrada");

        $item->update([
            'nome' => $request->nome,
            'valor' => $request->valor,
            'tipo' => $request->tipo
        ]);
        return redirect()->route('configuracoes');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Configuracoes::find($id);
        if(!$item) return redirect()->route('home');
        $item->delete();
        

        return redirect()->route('configuracoes')->with('success', 'Configuração excluída com sucesso');
    }

    private function table($registers) {

        $legends = ['Nome', 'Valor', 'Tipo'];
        $list = [];
        foreach ($registers as $k => $v) {

            $list[$k] = [
                'nome' => $v['nome'],
                'valor' => $v['valor'],
                'tipo' => $v['tipo'],
                'btns' => [
                    ['link' => route('configuracoes.edit', ['id'=> $v['id']]), 'legend' => '✏️'],
                    ['link' => route('configuracoes.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],
                    
                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = Configuracoes::find($id);

        $inputs = [
            [
                'type' => 'text',
                'id' => 'nome',
                'name' => 'nome',
                'title' => 'Nome',
                'placeholder' => '',
                'required' => true,
                'value' => $item['nome'] ?? old('nome'),
            ],
            [
                'type' => 'select',
                'id' => 'tipo',
                'name' => 'tipo',
                'title' => 'Tipo',
                'placeholder' => '',
                'required' => true,
                'value' => $item['tipo']??old('tipo'),
                'options' => [
                    ['legend' => 'Texto', 'value' => 'Texto'],
                    ['legend' => 'Número', 'value' => 'Numero'],
                    ['legend' => 'Password', 'value' => 'Password'],
                ]
            ],
            [
                'type' => 'textarea',
                'id' => 'valor',
                'name' => 'valor',
                'title' => 'Valor',
                'placeholder' => '',
                'required' => true,
                'value' => $item['valor']??old('valor'),
            ]
            
        ];

        return $inputs;
    }
}
