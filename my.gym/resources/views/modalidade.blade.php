<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/modalidade.css') }}">
    <title>Document</title>
</head>
<body>
    @foreach ($modalidade as $modalidade)
        <h2>{{ $modalidade['modalidade'] }}</h2>
        <p>{{ $modalidade['professor'] }}</p>
        <p>{{ $modalidade['horário'] }}</p>
    @endforeach
</body>
</html>