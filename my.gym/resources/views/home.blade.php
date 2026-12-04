@extends('layouts.app')

@section('conteudo')
    <section class="hero">
        <div>
            <h1>Sua saúde guiada por quem entende <mark>de verdade.</mark></h1>
            <a class="btn btn-vidro" href="{{ route('plano') }}">Quero saber mais!</a>
        </div>
        <img src="{{ asset('imagens/home/image 1.png') }}" alt="Aluna treinando na academia">
    </section>

    <section id="sobre" class="secao">
        <h2 class="titulo">O treino é só o primeiro passo.</h2>
        <p>Na my.gym, você tem tudo para cuidar do seu bem-estar e ficar bem por inteiro.</p>

        <div class="grade-3">
            <a class="card-foto" href="{{ route('plano') }}" style="background-image: url('{{ asset('imagens/home/image 2.png') }}')">
                <strong>Deixe o ego na recepção, traga apenas a vontade</strong>
                <span>Nossa infraestrutura</span>
            </a>
            <a class="card-foto" href="{{ route('plano') }}" style="background-image: url('{{ asset('imagens/home/image 3.png') }}')">
                <strong>Resultados não ligam para a sua falta de tempo</strong>
                <span>Acompanhamento personalizado</span>
            </a>
            <a class="card-foto" href="{{ route('plano') }}" style="background-image: url('{{ asset('imagens/home/image 4.png') }}')">
                <strong>Para quem gosta de quebrar limites</strong>
                <span>Sem treino "fofo"</span>
            </a>
        </div>

        <a class="btn" href="{{ route('plano') }}">Quero saber mais!</a>
    </section>
@endsection
