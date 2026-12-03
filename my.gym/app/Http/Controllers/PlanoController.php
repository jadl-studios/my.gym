<?php

namespace App\Http\Controllers;
use Illuminate\Routing\Controller;

class PlanoController extends Controller
{
    public function index()
{
    if(session('usuario_logado.tipo') !== 'aluno'){
        return redirect()->route('login.aluno');
    }
    
    $plano = [
        ['tipo' => 'starter', 'preco' => 'R$ 79,90', 'inclui' => 'Acesso aos equipamentos, 1 modalidade por dia'],
        ['tipo' => 'intermediate', 'preco' => 'R$ 109,90', 'inclui' => 'Acesso aos equipamentos, 2 modalidades por dia, 2 agendamentos de aulas (coletivas ou pessoais) por semana'],
        ['tipo' => 'advanced', 'preco' => 'R$ 159,90', 'inclui' => 'Acesso aos equipamentos, 3 modalidades por dia, 6 agendamentos de aulas (coletivas ou pessoais) por semana']
    
    ];
    return view('plano', ['plano' => $plano]);}
}
