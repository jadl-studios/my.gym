<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/agendamento.css') }}">
    <title>Document</title>
</head>
<body>
    @foreach ($agendamento as $agendamento)
        <h2>{{ $agendamento['tipo'] }}</h2>
        <p>{{ $agendamento['professor'] }}</p>
        <p>{{ $agendamento['horário'] }}</p>
        <p>{{ $agendamento['data'] }}</p>
        <p>{{ $agendamento['status'] }}</p>
    @endforeach
</body>
</html>