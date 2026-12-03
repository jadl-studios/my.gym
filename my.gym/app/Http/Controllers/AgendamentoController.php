<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class AgendamentoController extends Controller
{
    public function index()
{
    if(session('usuario_logado.tipo') !== 'aluno'){
        return redirect()->route('login.aluno');
    }
    
    $agendamento = [
    ['tipo' => 'Aula Particular', 'professor' => 'Robson C.', 'horario' => '14-15:00', 'data' => '04/12/2026', 'status' => 'Confirmado'],
    ['tipo' => 'Aula Coletiva', 'professor' => 'Marcelo L.', 'horario' => '06-07:00', 'data' => '18/12/2026', 'status' => 'Confirmado'],
    ['tipo' => 'Aula Coletiva', 'professor' => 'Rafaella W.', 'horario' => '16-18:00', 'data' => '07/01/2026', 'status' => 'Cancelado'],
    ['tipo' => 'Aula Particular', 'professor' => 'Amanda A.', 'horario' => '10-11:00', 'data' => '13/12/2026', 'status' => 'Confirmado']
    
];
return view('agendamento', ['agendamento' => $agendamento]);}
}