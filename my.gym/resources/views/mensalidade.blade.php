<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/mensalidade.css') }}">
    <title>Document</title>
</head>
<body>
    @foreach ($mensalidade as $mensalidade)
        <h2>{{ $mensalidade['aluno'] }}</h2>
        <p>{{ $mensalidade['plano'] }}</p>
        <p>{{ $mensalidade['vencimento'] }}</p>
        <p>{{ $mensalidade['status'] }}</p>
    @endforeach
</body>
</html>