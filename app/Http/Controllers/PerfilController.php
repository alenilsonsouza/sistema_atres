<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    public function edit() {

        $item = Auth::user();

        return view('store', [
            'page' => 'perfil',
            'title' => 'Editar Meu Perfil - '.$item->name,
            'action' => route('perfil.update'),
            'flash' => Flash::get(),
            'inputs' => $this->form($item->id)
        ]);
    }

    public function update(UserRequest $request) {

        
        $id = Auth::user()->id;
        $user = User::find($id);

        if(!$user) return redirect()->route('home');

        $user->name = $request->name;
        $user->email = $request->email;
        $user->username = $request->username;
        if(!empty($request->password)) {
            $user->password = $request->password;
        }
        $user->save();
        return redirect()->route('perfil.edit')->with('success', 'Perfil atualizado com sucesso');

    }

    private function form($id = NULL)
    {

        $item = User::find($id);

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
                'title' => 'Nome de usuário',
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
                'title' => 'Digite a senha se for alterar',
                'placeholder' => '',
                'required' => isset($item['password'])?false:true,
                'value' => '',
            ],
            
        ];

        return $inputs;
    }
}
