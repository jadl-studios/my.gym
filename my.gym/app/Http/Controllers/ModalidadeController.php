<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class ModalidadeController extends Controller
{
    public function index()
{
    if(in_array(session('usuario_logado.tipo'), ['aluno', 'professor']) == false){
        return redirect()->route('login.aluno');
    }
    
    $modalidade = [
    ['modalidade' => 'Musculação', 'professor' => 'Zeca M.', 'horario' => 'Segunda a Sábado, das 05:00 às 22:00'],
    ['modalidade' => 'Judô', 'professor' => 'Márcia C.', 'horario' => 'Segunda, Quarta e Sexta, das 19:00 às 21:00'],
    ['modalidade' => 'Jump', 'professor' => 'Cláudia P.', 'horario' => 'Segunda, Quarta e Sexta, das 06:00 às 07:00 e Sábado, das 08:00 às 09:00'],
    
];
return view('modalidade', ['modalidade' => $modalidade]);}
}