<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/plano.css') }}">
    <title>Document</title>
</head>
<body>
    @foreach ($planos as $plano)
        <div class="plano">
            <h2>{{ $plano->nome }}</h2>
            <p>{{ $plano->preco }}</p>
            <p>Duração: {{ $plano->duracao }}</p>
            <p>Descrição: {{ $plano->descricao }}</p>
        </div>
    @endforeach

</body>
</html>