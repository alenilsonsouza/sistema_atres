<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Services\Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login() {

        return view('login',[
            'flash' => Flash::get()
        ]);
    }

    public function auth(AuthRequest $request) {

        $login = filter_var($request->login, FILTER_VALIDATE_EMAIL)?'email':'username';

        $credentials = [
            $login => $request->login,
            'password' => $request->password
        ];

        if(Auth::attempt($credentials)) {
            return redirect()->route('home');
        } else {
            Flash::set('Login ou Senha Inválido!');
            return redirect()->route('login')->withInput();
        }
    }

    public function logout() {
        Auth::logout();
        Flash::set('Você saiu do sistema!');
        return redirect()->route('login');
        
    }
}
