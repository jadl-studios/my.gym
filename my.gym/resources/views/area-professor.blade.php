@extends('layouts.app')

@section('titulo', 'Área do Professor - my.gym')

@section('conteudo')
    <section class="secao estreita">
        <div class="painel perfil">
            <span class="avatar">{{ mb_substr(session('usuario_logado.nome'), 0, 1) }}</span>
            <div>
                <h1>Studio <span class="gradiente">SENAIFit</span></h1>
                <p><strong>Nome do personal:</strong> {{ session('usuario_logado.nome') }}</p>
                <h2 class="gradiente">Modalidades:</h2>
                <ul>
                    <li>Judô</li>
                    <li>Musculação</li>
                    <li>Jump</li>
                </ul>
            </div>
        </div>

        <h2 class="painel titulo-painel">Agendamentos</h2>
        <a class="btn" href="{{ route('mensalidade') }}">Conferir mensalidades</a>

        <div class="painel lista">
            <div class="item"><span class="avatar">M</span><div><small>25/11/2026 - 16:00</small><strong>Treino de Braço - Miguel R.</strong></div></div>
            <div class="item"><span class="avatar">C</span><div><small>28/11/2026 - 14:00</small><strong>Treino de Perna - Claudia G.</strong></div></div>
            <div class="item"><span class="avatar">M</span><div><small>05/12/2026 - 09:30</small><strong>Judô - Michael V.</strong></div></div>
        </div>
    </section>
@endsection
