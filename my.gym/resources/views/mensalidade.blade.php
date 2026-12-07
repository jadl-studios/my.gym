@extends('layouts.app')

@section('titulo', 'Mensalidades - my.gym')

@section('conteudo')
    <section class="secao estreita">
        <h1 class="titulo">Mensalidades</h1>

        <table class="painel tabela">
            <thead><tr><th>Aluno</th><th>Plano</th><th>Vencimento</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($mensalidades as $mensalidade)
                    <tr>
                        <td>{{ $mensalidade['aluno'] }}</td>
                        <td>{{ $mensalidade['plano'] }}</td>
                        <td>{{ $mensalidade['vencimento'] }}</td>
                        <td><span class="status status-{{ Str::slug($mensalidade['status']) }}">{{ $mensalidade['status'] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4">Nenhuma mensalidade encontrada.</td></tr>
                @endforelse
            </tbody>
        </table>

        @if (session('usuario_logado.tipo') === 'professor')
            <form class="painel formulario" method="POST" action="{{ route('mensalidade.post') }}">
                @csrf
                <h2>Cadastrar mensalidade</h2>
                @include('partials.erros')
                <input name="aluno" placeholder="Aluno" value="{{ old('aluno') }}" required>
                <select name="plano" required>
                    <option>Mensal</option>
                    <option>Trimestral</option>
                    <option>Semestral</option>
                    <option>Anual</option>
                </select>
                <input type="date" name="vencimento" value="{{ old('vencimento') }}" required>
                <select name="status" required>
                    <option>Pago</option>
                    <option>Em aberto</option>
                    <option>Atrasado</option>
                </select>
                <button class="btn" type="submit">Cadastrar</button>
            </form>
        @endif
    </section>
@endsection
