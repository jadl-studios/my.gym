<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/plano.css') }}">
    <title>Document</title>
</head>
<body>
    @foreach ($aluno as $aluno)
        <h2>{{ $aluno['nome'] }}</h2>
        <p>{{ $aluno['plano'] }}</p>
        <p>{{ $aluno['professor responsável'] }}</p>
    @endforeach

</body>
</html>