<?php

namespace App\Http\Controllers;

use App\Http\Requests\AcessoPaginaRequest;
use App\Models\AcessoPagina;
use App\Services\Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AcessoPaginaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = AcessoPagina::query();

        if ($query) $query->where('pagina', 'LIKE', "%{$search}%");

        $items = $query->paginate(50);

        $table = $this->table($items);

        return view('list', [
            'page' => 'acesso',
            'title' => 'Acesso Páginas',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('acessopaginas.create'), 'legend' => 'Adicionar']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('store', [
            'page' => 'acesso',
            'title' => 'Adicionar Acesso de Página',
            'action' => route('acessopaginas.store'),
            'inputs' => $this->form()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AcessoPaginaRequest $request)
    {
        AcessoPagina::create([
            'pagina' => $request->pagina,
            'slug' => Str::slug($request->pagina,'-'),
            'descricao' => $request->descricao
        ]);

        return redirect()->route('acessopaginas');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = AcessoPagina::find($id);
        if (!$item) return redirect()->route('acessopaginas');


        return view('store', [
            'page' => 'acesso',
            'title' => 'Editar Acesso - ' . $item->pagina,
            'action' => route('acessopaginas.update', ['id' => $item->id]),
            'inputs' => $this->form($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AcessoPaginaRequest $request, string $id)
    {
        $item = AcessoPagina::find($id);

        if (!$item) return redirect()->route("acessopaginas");

        $item->update([
            'pagina' => $request->pagina,
            'slug' => Str::slug($request->pagina,'-'),
            'descricao' => $request->descricao
        ]);

        return redirect()->route('acessopaginas');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = AcessoPagina::find($id);
        if ($item) {
            $item->delete();
        }

        return redirect()->route('acessopaginas');
    }

    private function table($registers)
    {

        $legends = ['Página', 'Descrição'];
        $list = [];
        foreach ($registers as $k => $v) {
            $list[$k] = [
                'pagina' => $v['pagina'],
                'descricao' => $v['descricao'],
                'btns' => [
                    ['link' => '', 'legend' => 'Gerenciar Acesso'],
                    ['link' => route('acessopaginas.edit', ['id' => $v['id']]), 'legend' => '✏️'],
                    ['link' => route('acessopaginas.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],

                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = AcessoPagina::find($id);

        $inputs = [
            [
                'type' => 'text',
                'id' => 'pagina',
                'name' => 'pagina',
                'title' => 'Página',
                'placeholder' => '',
                'required' => true,
                'value' => $item['pagina'] ?? old('pagina'),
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

        ];

        return $inputs;
    }
}
