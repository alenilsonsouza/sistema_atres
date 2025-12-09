<?php

namespace App\Http\Controllers\CadastrosGerais;

use App\Http\Controllers\Controller;
use App\Http\Requests\TipoReceitaDespesaRequest;
use App\Models\TipoReceitaDespesa;
use App\Services\Flash;
use Illuminate\Http\Request;

class TipoDespesasReceitasController extends Controller
{
    public function index(Request $request, $tipo) {

        $search = $request->search;

        $query = TipoReceitaDespesa::query();

        if($query) $query->where('nome','LIKE',"%{$search}%");

        $items = $query->where('tipo', $tipo)->orderBy('nome', 'asc')->paginate(50);
        
        $table = $this->table($items);

        
        return view('list', [
            'page' => 'cadastros',
            'title' => $this->title($tipo),
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('tipodepesasreceitas.create',['tipo' => $tipo]), 'legend' => 'Adicionar']
        ]);
    }

    public function create(string $tipo){
        return view('store',[
            'page' => 'cadastros',
            'title' => 'Adicionar '.$this->title($tipo),
            'action' => route('tipodepesasreceitas.store', ['tipo' => $tipo]),
            'inputs' => $this->form()
        ]);
    }

    public function store(TipoReceitaDespesaRequest $request, $tipo){

        TipoReceitaDespesa::create([
            'nome' => $request->nome,
            'tipo' => $tipo
        ]);

        return redirect()->route('tipodepesasreceitas', ['tipo' => $tipo]);
    }

    public function edit(string $id) {

        $item = TipoReceitaDespesa::find($id);
        if(!$item) return redirect()->route('tipodepesasreceitas');

        return view('store', [
            'page' => $item->tipo == 'RECEITA'? 'receitas':'despesas',
            'title' => 'Editar - '.$item->nome,
            'action' => route('tipodepesasreceitas.update', ['id' => $item->id, 'tipo' => $item->tipo]),
            'inputs' => $this->form($id)
        ]);
    }

    public function update(TipoReceitaDespesaRequest $request, string $id, string $tipo) {
        $item = TipoReceitaDespesa::find($id);

        if(!$item) return redirect()->route("tipodepesasreceitas", ['tipo' => $tipo]);

        $item->update([
            'nome' => $request->nome,
            'tipo' => $tipo
        ]);
        return redirect()->route('tipodepesasreceitas', ['tipo' => $tipo]);
    }

    public function destroy(string $id, string $tipo) {

        $item = TipoReceitaDespesa::find($id);
        $tipo = $item->tipo;
        if($item) {
            $item->delete();
        }

        return redirect()->route('tipodepesasreceitas', ['tipo' => $tipo]);

    }

    private function table($registers){

        $legends = ['Nome'];
        $list = [];
        foreach ($registers as $k => $v) {

            $list[$k] = [
                'nome' => $v['nome'],
                'btns' => [
                    ['link' => route('tipodepesasreceitas.edit', ['id'=> $v['id'], 'tipo' => $v['tipo']]), 'legend' => '✏️'],
                    ['link' => route('tipodepesasreceitas.destroy', ['id' => $v['id'], 'tipo' => $v['tipo']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],
                    
                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL) {
        
        $item = TipoReceitaDespesa::find($id);

        $inputs = [
            [
                'type' => 'text',
                'id' => 'nome',
                'name' => 'nome',
                'title' => 'Nome',
                'placeholder' => '',
                'required' => true,
                'value' => $item['nome'] ?? old('nome'),
            ]
            
        ];

        return $inputs;
    }

    private function title(string $tipo):string {
        return ($tipo == 'RECEITA')?'Tipos de Receita':'Tipos de Despesa';
    }
}
