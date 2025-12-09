<?php

namespace App\Http\Controllers\CadastrosGerais;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;
use App\Services\CategoriaTitle;
use App\Services\Flash;
use App\Services\Moeda;
use Exception;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $tipo)
    {
        $search = $request->search;

        $query = Categoria::query();

        if ($query) $query->where('nome', 'LIKE', "%{$search}%");

        $items = $query->where('tipo', $tipo)->paginate(50);

        $table = $this->table($items);

        return view('list', [
            'page' => 'cadastros',
            'title' => CategoriaTitle::text($tipo),
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('categorias.create', ['tipo' => $tipo]), 'legend' => 'Adicionar']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $tipo)
    {
        return view('store', [
            'page' => 'cadastros',
            'title' => 'Adicionar ' . CategoriaTitle::text($tipo),
            'action' => route('categorias.store', ['tipo' => $tipo]),
            'inputs' => $this->form()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoriaRequest $request, $tipo)
    {

        try {
            Categoria::create([
                'nome' => $request->nome,
                'valor' => Moeda::BrToUSD($request->valor),
                'tipo' => $tipo
            ]);

            return redirect()->route('categorias', ['tipo' => $tipo])->with("success", 'Categoria cadastrada!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Categoria não cadastrada: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id, $tipo)
    {
        $item = Categoria::find($id);
        if (!$item) return redirect()->route('categorias', ['tipo' => $tipo]);

        return view('store', [
            'page' => 'cadastros',
            'title' => 'Editar Taxa Administrativa - ' . $item->nome,
            'action' => route('categorias.update', ['id' => $item->id, 'tipo' => $tipo]),
            'inputs' => $this->form($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoriaRequest $request, string $id, string $tipo)
    {
        $item = Categoria::find($id);

        if (!$item) return redirect()->route("categorias", ['tipo' => $tipo]);
        try{
        $item->update([
            'nome' => $request->nome,
            'valor' => Moeda::BrToUSD($request->valor)
        ]);
        return redirect()->route('categorias', ['tipo' => $tipo]);

        } catch(Exception $e){
            return redirect()->back()->with('error','Categoria não atualizada: ',$e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, string $tipo)
    {
        $item = Categoria::find($id);
        if (!$item) return redirect()->route('home');
        $tipo = $item->tipo;
        $item->delete();


        return redirect()->route('categorias', ['tipo' => $tipo]);
    }

    private function table($registers)
    {

        $legends = ['Nome', 'Valor'];
        $list = [];
        foreach ($registers as $k => $v) {

            $list[$k] = [
                'nome' => $v['nome'],
                'valor' => Moeda::USDToBr($v['valor'], true),
                'btns' => [
                    ['link' => route('categorias.edit', ['id' => $v['id'], 'tipo' => $v['tipo']]), 'legend' => '✏️'],
                    ['link' => route('categorias.destroy', ['id' => $v['id'], 'tipo' => $v['tipo']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],

                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = Categoria::find($id);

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
                'id' => 'valor',
                'name' => 'valor',
                'title' => 'Valor',
                'placeholder' => '0,00',
                'required' => true,
                'value' => isset($item['valor']) ? Moeda::USDToBr($item['valor']) : old('valor'),
                'params' => 'class=moeda'
            ],
        ];

        return $inputs;
    }
}
