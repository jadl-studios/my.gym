@extends('layouts.app')

@section('titulo', 'Professores - my.gym')

@section('conteudo')
    <section class="secao estreita">
        <h1 class="titulo">Professores</h1>

        <table class="painel tabela">
            <thead><tr><th>Nome</th><th>CREF</th><th>Modalidade</th></tr></thead>
            <tbody>
                @foreach ($professores as $professor)
                    <tr>
                        <td>{{ $professor['nome'] }}</td>
                        <td>{{ $professor['cref'] }}</td>
                        <td>{{ $professor['modalidade'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if (session('usuario_logado.tipo') === 'professor')
            <form class="painel formulario" method="POST" action="{{ route('professor.post') }}">
                @csrf
                <h2>Cadastrar professor</h2>
                @include('partials.erros')
                <input name="nome" placeholder="Nome" value="{{ old('nome') }}" required>
                <input name="cref" placeholder="CREF" value="{{ old('cref') }}" required>
                <input name="modalidade" placeholder="Modalidade" value="{{ old('modalidade') }}" required>
                <button class="btn" type="submit">Cadastrar</button>
            </form>
        @endif
    </section>
@endsection
