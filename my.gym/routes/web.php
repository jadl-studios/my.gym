<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginAlunoController;
use App\Http\Controllers\LoginProfessorController;
use App\Http\Controllers\AreaAlunoController;
use App\Http\Controllers\AreaProfessorController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\MensalidadeController;
use App\Http\Controllers\ModalidadeController;
use App\Http\Controllers\PlanoController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\ProfessorController;

Route::get('/', [HomeController::class, 'index'])->name('home');

//Login Aluno
Route::get('/login-aluno', [LoginAlunoController::class, 'index'])->name('login.aluno');
Route::post('/login-aluno', [LoginAlunoController::class, 'login'])->name('login.aluno.post');

// Login Professor
Route::get('/login-professor', [LoginProfessorController::class, 'index'])->name('login.professor');
Route::post('/login-professor', [LoginProfessorController::class, 'login'])->name('login.professor.post');

// Logout Aluno e Professor
Route::post('/logout.aluno', [LoginAlunoController::class, 'logout'])->name('logout.aluno');
Route::post('/logout.professor', [LoginProfessorController::class, 'logout'])->name('logout.professor');

// Área do Aluno e Professor
Route::get('/area-aluno', [AreaAlunoController::class, 'index'])->name('area.aluno');
Route::get('/area-professor', [AreaProfessorController::class, 'index'])->name('area.professor');


Route::get('/agendamento', [AgendamentoController::class, 'index'])->name('agendamento');
Route::post('/agendamento', [AgendamentoController::class, 'store'])->name('agendamento.post');

Route::get('/mensalidade', [MensalidadeController::class, 'index'])->name('mensalidade');
Route::post('/mensalidade', [MensalidadeController::class, 'store'])->name('mensalidade.post');

Route::get('/modalidade', [ModalidadeController::class, 'index'])->name('modalidade');
Route::post('/modalidade', [ModalidadeController::class, 'store'])->name('modalidade.post');

Route::get('/plano', [PlanoController::class, 'index'])->name('plano');

Route::get('/aluno', [AlunoController::class, 'index'])->name('aluno');
Route::post('/aluno', [AlunoController::class, 'store'])->name('aluno.post');

Route::get('/professor', [ProfessorController::class, 'index'])->name('professor');
Route::post('/professor', [ProfessorController::class, 'store'])->name('professor.post');
