<?php

namespace App\Http\Controllers\CadastrosGerais;

use App\Http\Controllers\Controller;
use App\Http\Requests\EstadoRequest;
use App\Models\Cidade;
use App\Models\Estado;
use App\Services\Flash;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Estado::query();

        if($query) $query->where('nome','LIKE',"%{$search}%");


        $items = $query->paginate(50);
        
        $table = $this->table($items);

        return view('list', [
            'page' => 'cadastros',
            'title' => 'Estados',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('estado.create'), 'legend' => 'Adicionar']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('store',[
            'page' => 'cadastros',
            'title' => 'Adicionar Estado',
            'action' => route('estado.store'),
            'inputs' => $this->form()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EstadoRequest $request)
    {
        
        Estado::create([
            'name' => $request->name,
            'uf' => $request->uf,
        ]);

        return redirect()->route('estado');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Estado::find($id);
        if(!$item) return redirect()->route('estado');

        return view('store', [
            'page' => 'associados',
            'title' => 'Editar Estado - '.$item->name,
            'action' => route('estado.update', ['id' => $item->id]),
            'inputs' => $this->form($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EstadoRequest $request, string $id)
    {

        $item = Estado::find($id);

        if(!$item) return redirect()->route("estado");

        $item->update([
            'name' => $request->name,
            'uf' => $request->uf,
        ]);
        return redirect()->route('estado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Estado::find($id);
        if($item) {
            $item->delete();
        }

        return redirect()->route('estado');
    }

    private function table($registers) {

        $legends = ['Nome', 'UF', 'Total Cidades'];
        $list = [];
        foreach ($registers as $k => $v) {

            $totalCidades = Cidade::where('uf', $v['id'])->count();

            $list[$k] = [
                'nome' => $v['nome'],
                'uf' => $v['uf'],
                'totalCidades' => $totalCidades,
                'btns' => [
                    ['link' => route('estado.edit', ['id'=> $v['id']]), 'legend' => '✏️'],
                    ['link' => route('estado.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],
                    
                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = Estado::find($id);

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
                'type' => 'text',
                'id' => 'uf',
                'name' => 'uf',
                'title' => 'UF',
                'placeholder' => '',
                'required' => true,
                'value' => $item['uf'] ?? old('uf')
            ]
            
        ];

        return $inputs;
    }
}
