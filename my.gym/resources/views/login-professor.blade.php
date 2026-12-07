@extends('layouts.app')

@section('titulo', 'Login Professor - my.gym')

@section('conteudo')
    <section class="login" style="background-image: url('{{ asset('imagens/login-professor/image 8.png') }}')">
        <div class="vidro">
            <h1>Boas-vindas ao Espaço do Professor</h1>
            <p>Use seu documento de acesso para gerenciar a sua conta!</p>

            <form method="POST" action="{{ route('login.professor.post') }}">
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
