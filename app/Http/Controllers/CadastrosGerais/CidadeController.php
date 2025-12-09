<?php

namespace App\Http\Controllers\CadastrosGerais;

use App\Http\Controllers\Controller;
use App\Http\Requests\CidadeRequest;
use App\Models\Cidade;
use App\Models\Estado;
use App\Services\Flash;
use Illuminate\Http\Request;

class CidadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Cidade::query();

        if($query) $query->where('nome','LIKE',"%{$search}%");


        $items = $query->paginate(50);
        
        $table = $this->table($items);

        return view('list', [
            'page' => 'cadastros',
            'title' => 'Cidades',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('cidade.create'), 'legend' => 'Adicionar']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('store',[
            'page' => 'cadastros',
            'title' => 'Adicionar Cidade',
            'action' => route('cidade.store'),
            'inputs' => $this->form()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CidadeRequest $request)
    {
        Cidade::create([
            'nome' => $request->nome,
            'uf' => $request->uf,
        ]);

        return redirect()->route('cidade');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Cidade::find($id);
        if(!$item) return redirect()->route('cidade');

        return view('store', [
            'page' => 'cadastros',
            'title' => 'Editar Cidade - '.$item->nome,
            'action' => route('cidade.update', ['id' => $item->id]),
            'inputs' => $this->form($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CidadeRequest $request, string $id)
    {
        $item = Cidade::find($id);

        if(!$item) return redirect()->route('cidade');

        $item->update([
            'nome' => $request->nome,
            'uf' => $request->uf,
        ]);
        return redirect()->route('cidade');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Cidade::find($id);
        if($item) {
            $item->delete();
        }

        return redirect()->route('cidade');
    }

    private function table($registers) {

        $legends = ['Nome', 'UF'];
        $list = [];
        foreach ($registers as $k => $v) {

            $list[$k] = [
                'nome' => $v['nome'],
                'uf' => $registers[$k]->estado->uf,
                'btns' => [
                    ['link' => route('cidade.edit', ['id'=> $v['id']]), 'legend' => '✏️'],
                    ['link' => route('cidade.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],
                    
                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = Cidade::find($id);

        $estados = Estado::orderBy("nome",'asc')->get();
        $estadosOption = [];
        foreach($estados as $k => $v) {
            $estadosOption[$k]['legend'] = $v['nome'];
            $estadosOption[$k]['value'] = $v['id'];
        }

        $inputs = [
            [
                'type' => 'select',
                'id' => 'uf',
                'name' => 'uf',
                'title' => 'Estado',
                'placeholder' => '',
                'required' => true,
                'value' => $item['uf'] ?? old('uf'),
                'options' => $estadosOption
            ],
            [
                'type' => 'text',
                'id' => 'nome',
                'name' => 'nome',
                'title' => 'Cidade',
                'placeholder' => '',
                'required' => true,
                'value' => $item['nome'] ?? old('nome'),
            ]
            
            
        ];

        return $inputs;
    }
}
