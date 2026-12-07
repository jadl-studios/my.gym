@extends('layouts.app')

@section('titulo', 'Modalidades - my.gym')

@section('conteudo')
    <section class="secao estreita">
        <h1 class="titulo">Modalidades</h1>

        <table class="painel tabela">
            <thead><tr><th>Modalidade</th><th>Professor</th><th>Horário</th></tr></thead>
            <tbody>
                @foreach ($modalidades as $modalidade)
                    <tr>
                        <td>{{ $modalidade['modalidade'] }}</td>
                        <td>{{ $modalidade['professor'] }}</td>
                        <td>{{ $modalidade['horario'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if (session('usuario_logado.tipo') === 'professor')
            <form class="painel formulario" method="POST" action="{{ route('modalidade.post') }}">
                @csrf
                <h2>Cadastrar modalidade</h2>
                @include('partials.erros')
                <input name="modalidade" placeholder="Modalidade" value="{{ old('modalidade') }}" required>
                <input name="professor" placeholder="Professor" value="{{ old('professor', session('usuario_logado.nome')) }}" required>
                <input name="horario" placeholder="Ex.: Terça e Quinta, das 18:00 às 19:00" value="{{ old('horario') }}" required>
                <button class="btn" type="submit">Cadastrar</button>
            </form>
        @endif
    </section>
@endsection
