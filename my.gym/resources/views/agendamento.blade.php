@extends('layouts.app')

@section('titulo', 'Aulas - my.gym')

@section('conteudo')
    <section class="secao estreita">
        <h1 class="titulo">Agendamento de aulas</h1>

        <table class="painel tabela">
            <thead><tr><th>Tipo</th><th>Professor</th><th>Data</th><th>Horário</th><th>Status</th></tr></thead>
            <tbody>
                @foreach ($agendamentos as $agendamento)
                    <tr>
                        <td>{{ $agendamento['tipo'] }}</td>
                        <td>{{ $agendamento['professor'] }}</td>
                        <td>{{ $agendamento['data'] }}</td>
                        <td>{{ $agendamento['horario'] }}</td>
                        <td><span class="status status-{{ Str::slug($agendamento['status']) }}">{{ $agendamento['status'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form class="painel formulario" method="POST" action="{{ route('agendamento.post') }}">
            @csrf
            <h2>Agendar aula</h2>
            @include('partials.erros')
            <select name="tipo" required>
                <option>Aula Particular</option>
                <option>Aula Coletiva</option>
            </select>
            <input name="professor" placeholder="Professor" value="{{ old('professor') }}" required>
            <input type="date" name="data" value="{{ old('data') }}" required>
            <input type="time" name="horario" value="{{ old('horario') }}" required>
            <button class="btn" type="submit">Agendar</button>
        </form>
    </section>
@endsection
