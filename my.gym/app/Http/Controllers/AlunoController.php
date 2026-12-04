<?php

namespace App\Http\Controllers;
use Illuminate\Routing\Controller;

class AlunoController extends Controller
{
    public function index()
{
    if (session('usuario_logado.tipo') !== 'professor') {
            return redirect()->route('login.professor');
        }
        
    $aluno = [
        ['nome' => 'Rafael T.', 'plano' => 'advanced', 'professor_responsavel' => 'Yuri I.'],
        ['nome' => 'Khellven G.', 'plano' => 'basic', 'professor_responsavel' => 'Simone F.'],
        ['nome' => 'Rayssa M.', 'plano' => 'intermediate', 'professor_responsavel' => 'Tatiani B.']
    
    ];
    return view('aluno', ['aluno' => $aluno]);}
}
