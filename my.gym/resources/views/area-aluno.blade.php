@extends('layouts.app')

@section('titulo', 'Área do Aluno - my.gym')

@section('conteudo')
    <section class="secao estreita">
        <div class="painel perfil">
            <span class="avatar">{{ mb_substr(session('usuario_logado.nome'), 0, 1) }}</span>
            <div>
                <h1>Studio <span class="gradiente">SENAIFit</span></h1>
                <p><strong>Nome do aluno:</strong> {{ session('usuario_logado.nome') }}</p>
                <h2 class="gradiente">Modalidades:</h2>
                <ul>
                    <li>Musculação</li>
                </ul>
            </div>
        </div>

        <h2 class="painel titulo-painel">Agendamentos</h2>
        <a class="btn" href="{{ route('mensalidade') }}">Conferir pagamentos</a>

        <div class="painel lista">
            <div class="item"><span class="avatar">J</span><div><small>25/11/2026 - 16:00</small><strong>Treino de Braço - Prof João</strong></div></div>
            <div class="item"><span class="avatar">L</span><div><small>28/11/2026 - 14:00</small><strong>Treino de Perna - Prof Laura</strong></div></div>
            <div class="item"><span class="avatar">A</span><div><small>05/12/2026 - 09:30</small><strong>Cardio 20:20 - Prof Aldo</strong></div></div>
        </div>
    </section>
@endsection
