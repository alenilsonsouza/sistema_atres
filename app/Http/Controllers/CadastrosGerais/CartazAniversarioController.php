<?php

namespace App\Http\Controllers\CadastrosGerais;

use App\Http\Controllers\Controller;
use App\Http\Requests\BirthdayFotoRequest;
use App\Models\BirthdatePhoto;
use App\Models\Cadastro;
use App\Services\File;
use App\Services\Flash;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CartazAniversarioController extends Controller
{
    public function index()
    {

        $items = BirthdatePhoto::paginate(100);

        $table = $this->table($items);

        return view('list', [
            'page' => 'categoria',
            'title' => 'Aniversariantes',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'flash' => Flash::get(),
            'pagination' => $items,
            'bt' => ['link' => route('cartazaniversario.create'), 'legend' => 'Adicionar']
        ]);
    }

    public function create()
    {
        return view('store', [
            'page' => 'cadastros',
            'title' => 'Adicionar Foto',
            'action' => route('cartazaniversario.store'),
            'inputs' => $this->form()
        ]);
    }

    public function store(BirthdayFotoRequest $request)
    {

        try {
            $data = $request->validated();
            $url = Storage::put('public', $data['foto']);
            $f = explode('/', $url);
            $f = end($f);
            $data['foto'] = $f;
            BirthdatePhoto::create($data);
            return redirect()->route('cartazaniversario')->with("success", 'Foto cadastrada!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Foto não cadastrada: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(string $id)
    {
        $item = BirthdatePhoto::find($id);
        if (!$item) return redirect()->route('cartazaniversario');

        return view('store', [
            'page' => 'cadastros',
            'title' => 'Editar Foto',
            'action' => route('cartazaniversario.update', ['id' => $item->id]),
            'inputs' => $this->form($id)
        ]);
    }

    public function update(BirthdayFotoRequest $request, string $id)
    {
        $item = BirthdatePhoto::find($id);

        if (!$item) return redirect()->route("cartazaniversario",);
        try {

            $data = $request->validated();
            if (isset($data['foto'])) {
                $url = Storage::put('public', $data['foto']);
                $f = explode('/', $url);
                $f = end($f);
                $data['foto'] = $f;
            }
            $item->update($data);
            return redirect()->route('cartazaniversario')->with("success", 'Foto atualizada!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Foto não atualizada: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(string $id)
    {
        $item = BirthdatePhoto::find($id);
        if (!$item) return redirect()->route('home');
        Storage::delete('public/'.$item->foto);
        $item->delete();

        return redirect()->route('cartazaniversario');
    }

    private function table($registers)
    {

        $legends = ['Foto', 'Ativo?'];
        $list = [];
        foreach ($registers as $k => $v) {

            $img = asset('storage/' . $v['foto']);

            $list[$k] = [
                'photo' => "<img src='$img' width='80' />",
                'active' => $v['active'],
                'btns' => [
                    ['link' => route('cartazaniversario.edit', ['id' => $v['id']]), 'legend' => '✏️'],
                    ['link' => route('cartazaniversario.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],

                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = BirthdatePhoto::find($id);

        $inputs = [
            [
                'type' => 'image',
                'placeholder' => 'Foto',
                'value' => $item['foto'] ?? old('foto'),
            ],
            [
                'type' => 'file',
                'id' => 'foto',
                'name' => 'foto',
                'title' => 'Foto',
                'placeholder' => '',
                'required' => isset($item['foto']) ? false : true,
                'value' => '',
            ],
            [
                'type' => 'select',
                'id' => 'active',
                'name' => 'active',
                'title' => 'Ativo',
                'placeholder' => '',
                'required' => true,
                'value' => $item['active'] ?? old('active'),
                'options' => [
                    ['legend' => 'Ativo', 'value' => 'ON'],
                    ['legend' => 'Inativo', 'value' => 'OFF']
                ]

            ],
        ];

        return $inputs;
    }
}
