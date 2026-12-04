<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AlunoController extends Controller
{
    public function index()
    {
        if (session('usuario_logado.tipo') !== 'professor') {
            return redirect()->route('login.professor');
        }

        $alunos = [
            ['nome' => 'Rafael T.', 'plano' => 'advanced', 'professor_responsavel' => 'Yuri I.'],
            ['nome' => 'Khellven G.', 'plano' => 'starter', 'professor_responsavel' => 'Simone F.'],
            ['nome' => 'Rayssa M.', 'plano' => 'intermediate', 'professor_responsavel' => 'Tatiani B.'],
        ];

        return view('aluno', ['alunos' => array_merge($alunos, session('alunos', []))]);
    }

    public function store(Request $request)
    {
        if (session('usuario_logado.tipo') !== 'professor') {
            return redirect()->route('login.professor');
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'plano' => ['required', 'in:starter,intermediate,advanced'],
            'professor_responsavel' => ['required', 'string', 'max:100'],
        ]);

        $request->session()->push('alunos', $dados);

        return redirect()->route('aluno')->with('sucesso', 'Aluno cadastrado!');
    }
}
