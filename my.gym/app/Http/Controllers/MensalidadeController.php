<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MensalidadeController extends Controller
{
    public function index()
    {
        if (! session('usuario_logado')) {
            return redirect()->route('login.aluno');
        }

        $mensalidades = [
            ['aluno' => 'Cristiano Ronaldo', 'plano' => 'Mensal', 'vencimento' => '10/12/2026', 'status' => 'Pago'],
            ['aluno' => 'Miguel R.', 'plano' => 'Mensal', 'vencimento' => '10/12/2026', 'status' => 'Pago'],
            ['aluno' => 'Paula T.', 'plano' => 'Trimestral', 'vencimento' => '04/02/2027', 'status' => 'Em aberto'],
            ['aluno' => 'Aisha M.', 'plano' => 'Mensal', 'vencimento' => '01/12/2026', 'status' => 'Atrasado'],
            ['aluno' => 'Carol S.', 'plano' => 'Semestral', 'vencimento' => '10/12/2026', 'status' => 'Pago'],
            ['aluno' => 'Luan V.', 'plano' => 'Anual', 'vencimento' => '10/12/2026', 'status' => 'Pago'],
        ];
        $mensalidades = array_merge($mensalidades, session('mensalidades', []));

        // O aluno só vê as próprias mensalidades
        if (session('usuario_logado.tipo') === 'aluno') {
            $mensalidades = array_filter($mensalidades, fn ($m) => $m['aluno'] === session('usuario_logado.nome'));
        }

        return view('mensalidade', ['mensalidades' => $mensalidades]);
    }

    public function store(Request $request)
    {
        if (session('usuario_logado.tipo') !== 'professor') {
            return redirect()->route('login.professor');
        }

        $dados = $request->validate([
            'aluno' => ['required', 'string', 'max:100'],
            'plano' => ['required', 'in:Mensal,Trimestral,Semestral,Anual'],
            'vencimento' => ['required', 'date'],
            'status' => ['required', 'in:Pago,Em aberto,Atrasado'],
        ]);
        $dados['vencimento'] = date('d/m/Y', strtotime($dados['vencimento']));

        $request->session()->push('mensalidades', $dados);

        return redirect()->route('mensalidade')->with('sucesso', 'Mensalidade cadastrada!');
    }
}
