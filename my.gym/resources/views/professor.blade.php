<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/plano.css') }}">
    <title>Document</title>
</head>
<body>
    @foreach ($professor as $professor)
        <h2>{{ $professor['nome'] }}</h2>
        <p>{{ $professor['cref'] }}</p>
        <p>{{ $professor['modalidade'] }}</p>
    @endforeach

</body>
</html>