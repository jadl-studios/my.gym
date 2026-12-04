<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AgendamentoController extends Controller
{
    public function index()
    {
        if (! session('usuario_logado')) {
            return redirect()->route('login.aluno');
        }

        $agendamentos = [
            ['tipo' => 'Aula Particular', 'professor' => 'Robson C.', 'horario' => '14:00 - 15:00', 'data' => '04/12/2026', 'status' => 'Confirmado'],
            ['tipo' => 'Aula Coletiva', 'professor' => 'Marcelo L.', 'horario' => '06:00 - 07:00', 'data' => '18/12/2026', 'status' => 'Confirmado'],
            ['tipo' => 'Aula Coletiva', 'professor' => 'Rafaella W.', 'horario' => '16:00 - 18:00', 'data' => '07/01/2027', 'status' => 'Cancelado'],
            ['tipo' => 'Aula Particular', 'professor' => 'Amanda A.', 'horario' => '10:00 - 11:00', 'data' => '13/12/2026', 'status' => 'Confirmado'],
        ];

        return view('agendamento', ['agendamentos' => array_merge($agendamentos, session('agendamentos', []))]);
    }

    public function store(Request $request)
    {
        if (! session('usuario_logado')) {
            return redirect()->route('login.aluno');
        }

        $dados = $request->validate([
            'tipo' => ['required', 'in:Aula Particular,Aula Coletiva'],
            'professor' => ['required', 'string', 'max:100'],
            'data' => ['required', 'date', 'after_or_equal:today'],
            'horario' => ['required', 'date_format:H:i'],
        ]);
        $dados['data'] = date('d/m/Y', strtotime($dados['data']));
        $dados['status'] = 'Confirmado';

        $request->session()->push('agendamentos', $dados);

        return redirect()->route('agendamento')->with('sucesso', 'Aula agendada!');
    }
}
