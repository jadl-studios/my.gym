@extends('layouts.app')

@section('titulo', 'Planos - my.gym')

@section('conteudo')
    <section class="secao">
        <h1 class="titulo">Nossos planos</h1>

        <div class="planos">
            @foreach ($planos as $plano)
                <article class="plano" style="background-image: url('{{ asset('imagens/home/image ' . ($loop->iteration + 1) . '.png') }}')">
                    <h2>Plano {{ ucfirst($plano['tipo']) }}</h2>
                    <p>{{ $plano['inclui'] }}</p>
                    <strong>{{ $plano['preco'] }}</strong>
                    <a class="btn" href="{{ route('login.aluno') }}">Assinar</a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
