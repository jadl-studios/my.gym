@extends('layouts.app')

@section('titulo', 'Alunos - my.gym')

@section('conteudo')
    <section class="secao estreita">
        <h1 class="titulo">Alunos</h1>

        <table class="painel tabela">
            <thead><tr><th>Nome</th><th>Plano</th><th>Professor responsável</th></tr></thead>
            <tbody>
                @foreach ($alunos as $aluno)
                    <tr>
                        <td>{{ $aluno['nome'] }}</td>
                        <td>{{ ucfirst($aluno['plano']) }}</td>
                        <td>{{ $aluno['professor_responsavel'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form class="painel formulario" method="POST" action="{{ route('aluno.post') }}">
            @csrf
            <h2>Cadastrar aluno</h2>
            @include('partials.erros')
            <input name="nome" placeholder="Nome" value="{{ old('nome') }}" required>
            <select name="plano" required>
                <option value="starter">Starter</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
            </select>
            <input name="professor_responsavel" placeholder="Professor responsável" value="{{ old('professor_responsavel', session('usuario_logado.nome')) }}" required>
            <button class="btn" type="submit">Cadastrar</button>
        </form>
    </section>
@endsection
