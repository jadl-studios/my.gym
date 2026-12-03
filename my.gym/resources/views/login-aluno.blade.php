<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Aluno - my.gym</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <header>
        <img src="{{ asset('img/login-aluno/logo.png') }}" alt="my.gym">
    </header>

    <main>
        <section class="card">
            <h1>Boas-vindas ao Espaço do Cliente</h1>
            <p>Use seu documento de acesso para gerenciar a sua conta!</p>

            <form method="POST" action="{{ route('login.aluno.post') }}">
                @csrf

                <input type="email" name="email" placeholder="EMAIL"
                       value="{{ old('email') }}" required>
                <input type="password" name="password" placeholder="Senha" required>

                @error('email')
                    <span class="erro">{{ $message }}</span>
                @enderror

                <button type="submit">Entrar</button>
            </form>
        </section>
    </main>
</body>
</html>