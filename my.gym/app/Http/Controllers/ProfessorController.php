<?php

namespace App\Http\Controllers;
use Illuminate\Routing\Controller;

class ProfessorController extends Controller
{
    public function index()
{
    
    $professor = [
        ['nome' => 'Pedro H.', 'cref' => '12345', 'modalidade' => 'judô'],
        ['nome' => 'Alane D.', 'cref' => '12600', 'modalidade' => 'jump'],
        ['nome' => 'Walter Q.', 'cref' => '162', 'modalidade' => 'musculação']
    
    ];
    return view('professor', ['professor' => $professor]);}
}
