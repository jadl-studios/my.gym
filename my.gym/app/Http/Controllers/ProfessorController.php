<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProfessorController extends Controller
{
    public function index()
    {
        if (! session('usuario_logado')) {
            return redirect()->route('login.professor');
        }

        $professores = [
            ['nome' => 'Pedro H.', 'cref' => '12345', 'modalidade' => 'Judô'],
            ['nome' => 'Alane D.', 'cref' => '12600', 'modalidade' => 'Jump'],
            ['nome' => 'Walter Q.', 'cref' => '162', 'modalidade' => 'Musculação'],
        ];

        return view('professor', ['professores' => array_merge($professores, session('professores', []))]);
    }

    public function store(Request $request)
    {
        if (session('usuario_logado.tipo') !== 'professor') {
            return redirect()->route('login.professor');
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'cref' => ['required', 'string', 'max:20'],
            'modalidade' => ['required', 'string', 'max:50'],
        ]);

        $request->session()->push('professores', $dados);

        return redirect()->route('professor')->with('sucesso', 'Professor cadastrado!');
    }
}
