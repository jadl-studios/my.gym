@extends('layouts.app')

@section('titulo', 'Login Aluno - my.gym')

@section('conteudo')
    <section class="login" style="background-image: url('{{ asset('imagens/login-aluno/imagem-fundo-login-aluno.png') }}')">
        <div class="vidro">
            <h1>Boas-vindas ao Espaço do Aluno</h1>
            <p>Use seu documento de acesso para gerenciar a sua conta!</p>

            <form method="POST" action="{{ route('login.aluno.post') }}">
                @csrf
                <input type="email" name="email" placeholder="E-mail" aria-label="E-mail" value="{{ old('email') }}" required>
                <input type="password" name="password" placeholder="Senha" aria-label="Senha" required>

                @error('email') <span class="erro">{{ $message }}</span> @enderror
                @error('password') <span class="erro">{{ $message }}</span> @enderror

                <button class="btn" type="submit">Entrar</button>
            </form>
        </div>
    </section>
@endsection
