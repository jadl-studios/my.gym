<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class LoginAlunoController extends Controller
{
    public function index()
    {
        return view('login-aluno');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($request->email === 'cristianoronaldo@email.com' && $request->password === '123456') {
            $request->session()->put('usuario_logado', [
                'nome' => 'Cristiano Ronaldo',
                'tipo' => 'aluno',
            ]);
            return redirect()->route('area.aluno');
        }

        return back()->withErrors([
            'email' => 'E-mail ou senha inválidos.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate('usuario_logado');
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}