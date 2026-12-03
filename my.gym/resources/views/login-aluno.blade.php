<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/login-aluno.css') }}">
    <title>Login Aluno - my.gym</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

</head>
<body>
    <header>
        <img class="logo" src="{{ asset('imagens/login-aluno/logo.png') }}" alt="my.gym">
        <img class="selo" src="{{ asset('imagens/login-aluno/bandeira-brasil.png') }}" alt="Bandeira do Brasil">
    </header>

    <main>
        <section class="card">
            <h1>Boas-vindas ao Espaço do Aluno</h1>
            <p>Use seu documento de acesso para gerenciar a sua conta!</p>

            <form method="POST" action="{{ route('login.aluno.post') }}">
                @csrf

                <input type="email" name="email" placeholder="E-mail" aria-label="E-mail"
                       value="{{ old('email') }}" autocomplete="email" required>
                <input type="password" name="password" placeholder="Senha" aria-label="Senha"
                       autocomplete="current-password" required>

                @error('email')
                    <span class="erro">{{ $message }}</span>
                @enderror

                @error('password')
                    <span class="erro">{{ $message }}</span>
                @enderror

                <button type="submit">Entrar</button>
            </form>
        </section>
    </main>
</body>
</html>