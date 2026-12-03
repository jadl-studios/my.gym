<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/plano.css') }}">
    <title>Document</title>
</head>
<body>
    @foreach ($plano as $plano)
        <h2>{{ $plano['tipo'] }}</h2>
        <p>{{ $plano['preco'] }}</p>
        <p>{{ $plano['inclui'] }}</p>
    @endforeach

</body>
</html>