<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/plano.css') }}">
    <title>Document</title>
</head>
<body>
    
    <form action="{{ route('login.professor.post') }}" method="POST">
    @csrf

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Senha</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Entrar</button>
</form>

    @foreach ($aluno as $aluno)
        <h2>{{ $aluno['nome'] }}</h2>
        <p>{{ $aluno['plano'] }}</p>
        <p>{{ $aluno['professor responsável'] }}</p>
    @endforeach

</body>
</html>