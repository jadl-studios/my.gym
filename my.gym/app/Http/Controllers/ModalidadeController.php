<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ModalidadeController extends Controller
{
    public function index()
    {
        if (! session('usuario_logado')) {
            return redirect()->route('login.aluno');
        }

        $modalidades = [
            ['modalidade' => 'Musculação', 'professor' => 'Zeca M.', 'horario' => 'Segunda a Sábado, das 05:00 às 22:00'],
            ['modalidade' => 'Judô', 'professor' => 'Márcia C.', 'horario' => 'Segunda, Quarta e Sexta, das 19:00 às 21:00'],
            ['modalidade' => 'Jump', 'professor' => 'Cláudia P.', 'horario' => 'Segunda, Quarta e Sexta, das 06:00 às 07:00 e Sábado, das 08:00 às 09:00'],
        ];

        return view('modalidade', ['modalidades' => array_merge($modalidades, session('modalidades', []))]);
    }

    public function store(Request $request)
    {
        if (session('usuario_logado.tipo') !== 'professor') {
            return redirect()->route('login.professor');
        }

        $dados = $request->validate([
            'modalidade' => ['required', 'string', 'max:50'],
            'professor' => ['required', 'string', 'max:100'],
            'horario' => ['required', 'string', 'max:150'],
        ]);

        $request->session()->push('modalidades', $dados);

        return redirect()->route('modalidade')->with('sucesso', 'Modalidade cadastrada!');
    }
}
