<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class MensalidadeController extends Controller
{
    public function index()
{
    if(in_array(session('usuario_logado.tipo'), ['aluno', 'professor']) == false){
        return redirect()->route('login.aluno');
    }
    $mensalidade = [
    ['aluno' => 'Miguel R.', 'plano' => 'Mensal', 'vencimento' => '10/12/2026', 'status' => 'Pago'],
    ['aluno' => 'Paula T.', 'plano' => 'Trimestral', 'vencimento' => '04/02/2027', 'status' => 'Em aberto'],
    ['aluno' => 'Aisha M.', 'plano' => 'Mensal', 'vencimento' => '01/12/2026', 'status' => 'Atrasado'],
    ['aluno' => 'Carol S.', 'plano' => 'Semestral', 'vencimento' => '10/12/2026', 'status' => 'Pago'],
    ['aluno' => 'Luan V.', 'plano' => 'Anual', 'vencimento' => '10/12/2026', 'status' => 'Pago']
];
return view('mensalidade', ['mensalidade' => $mensalidade]);
}
}