<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    private function filters(Request $request)
    {

        $filters = [
            [
                'type' => 'text',
                'id' => 'name',
                'name' => 'name',
                'title' => 'Nome',
                'placeholder' => '',
                'required' => false,
                'value' => $item['name'] ?? request('name'),
            ],
            [
                'type' => 'text',
                'id' => 'username',
                'name' => 'username',
                'title' => 'Nome de Usuário',
                'placeholder' => '',
                'required' => false,
                'value' => $item['username'] ?? request('username'),
            ],
            [
                'type' => 'email',
                'id' => 'email',
                'name' => 'email',
                'title' => 'E-mail',
                'placeholder' => '',
                'required' => false,
                'value' => $item['email'] ?? request('email'),
            ],
        ];

        return $filters;
    }

    public function index(Request $request) {

        $search = $request->search;

        $query = User::query();

        if($query) $query->where('name','LIKE',"%{$search}%");

        $userAuth = Auth::user();

        $allowedFilters = ['name', 'username', 'email'];

        foreach ($allowedFilters as $filter) {
            $query->when($request->filled($filter), function ($q) use ($request, $filter) {
                return $q->where($filter,'LIKE',"%{$request->input($filter)}%");
            });
        }

        $users = $query->where('id','!=',$userAuth->id)->paginate(50);
        
        $table = $this->table($users);

        return view('list', [
            'page' => 'usuarios',
            'title' => 'Usuários',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $users,
            'flash' => Flash::get(),
            'bt' => ['link' => route('user.create'), 'legend' => 'Adicionar'],
            'filters' => $this->filters($request)
        ]);

    }

    public function create() {

        return view('store',[
            'page' => 'pessoas',
            'title' => 'Adicionar Pessoa',
            'action' => route('user.store'),
            'inputs' => $this->form()
        ]);

    }

    public function store(UserRequest $request,) {

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'type' => $request->type,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user')->with('success', 'Usuário cadastrado com sucesso');
    }

    public function edit(string $id) {

        $user = User::find($id);
        if(!$user) return redirect()->route('user')->with('erro', 'Usuário não encontrado');

        return view('store', [
            'page' => 'usuarios',
            'title' => 'Editar Usuário - '.$user->name,
            'action' => route('user.update', ['id' => $user->id]),
            'inputs' => $this->form($id)
        ]);
    }

    public function update(UserRequest $request, string $id) {

        $user = User::find($id);

        if(!$user) return redirect()->route("user");

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->type = $request->type;
        if(!empty($request->password)) {
            $user->password = $request->password;
        }
        $user->save();
        return redirect()->route('user')->with('success', 'Usuário atualizado com sucesso');

    }

    public function destroy(string $id) {

        $user = User::find($id);
        if($user) {
            $user->delete();
        }

        return redirect()->route('user')->with('success', 'Usuário excluído com sucesso');


    }

    private function table($registers) {

        $legends = ['Nome', 'Nome de usuário','E-mail','Tipo de Usuário'];
        $list = [];
        foreach ($registers as $k => $v) {

            $list[$k] = [
                'nome' => $v['name'],
                'username' => $v['username'],
                'email' => $v['email'],
                'Tipo de usuário' => $v['type'],
                'btns' => [
                    ['link' => route('user.edit', ['id'=> $v['id']]), 'legend' => '✏️'],
                    ['link' => route('user.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],
                    
                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = User::find($id);

        $userConected = Auth::user();

        $optionsType = [];
        if($userConected->type == 'ADM') {
            $optionsType = [
                ['legend' => 'Administrador', 'value' => 'ADM'],
                ['legend' => 'Restrito', 'value' => 'RESTRITO']
            ];
        } elseif($userConected->type == 'DEV') {
            $optionsType = [
                ['legend' => 'Desenvolvedor', 'value' => 'DEV'],
                ['legend' => 'Administrador', 'value' => 'ADM'],
                ['legend' => 'Restrito', 'value' => 'RESTRITO']
            ];
        } else {
             $optionsType = [
                ['legend' => 'Restrito', 'value' => 'RESTRITO']
            ];
        }

        $inputs = [
            [
                'type' => 'text',
                'id' => 'name',
                'name' => 'name',
                'title' => 'Nome',
                'placeholder' => '',
                'required' => true,
                'value' => $item['name'] ?? old('name')
            ],
            [
                'type' => 'text',
                'id' => 'username',
                'name' => 'username',
                'title' => 'Nome de Usuário',
                'placeholder' => '',
                'required' => true,
                'value' => $item['username'] ?? old('username')
            ],
            [
                'type' => 'email',
                'id' => 'email',
                'name' => 'email',
                'title' => 'E-mail',
                'placeholder' => '',
                'required' => true,
                'value' => $item['email'] ?? old('email')
            ],
            [
                'type' => 'password',
                'id' => 'password',
                'name' => 'password',
                'title' => 'Senha'.($item?' (deixe em branco para manter a atual)':''),
                'placeholder' => '',
                'required' => isset($item['password'])?false:true,
                'value' => '',
            ],
            [
                'type' => 'select',
                'id' => 'type',
                'name' => 'type',
                'title' => 'Tipo de Usuário',
                'placeholder' => '',
                'required' => true,
                'value' => $item['type'] ?? old('type'),
                'options' => $optionsType
            ],
            
        ];

        return $inputs;
    }
}
