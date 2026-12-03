<!DOCTYPE html>
<html lang="pt BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/area-aluno.css') }}">

    <title>Área do Aluno - my.gym</title>
</head>
<body>
    <header>    
    <a href="{{ route('mensalidade') }}">
     <button type="submit">Mensalidades</button>
    </a>

    <a href="{{ route('modalidade') }}">
     <button type="submit">Modalidades</button>
    </a>

        <a href="{{ route('home') }}">
     <button type="submit">Home</button>
    </a>
</header>

    <h1>Bem-vindo, {{ session('usuario_logado.nome') }}</h1>
    
    <img src="{{ asset('imagens/area-aluno/image 1.png') }}" alt="Logo" width="400" height="300">
    <br><br>
    <img src="{{ asset('imagens/area-aluno/image 1.png') }}" alt="Foto do aluno perfil" width="400" height="300">
    <button type="submit">Planilhas</button> <button type="submit">Mensalidades</button> <button type="submit">Professores</button> <button type="submit">Aulas</button>

    <h4><strong>Studio SENAIFit</strong></h4>
    <img src="{{ asset('imagens/area-aluno/image 1.png') }}" alt="Foto do aluno" width="400" height="300"> <p><strong>Nome do aluno: </strong></p>
    <p><strong>Modalidades:</strong></p>
    <ul>
        <p><li>Musculação</li></p>
    </ul>
    <h4><strong>Agendamentos</strong></h4>
    <button type="submit">Conferir mensalidades</button>
    <br><br>
    <img src="{{ asset('imagens/area-aluno/image 1.png') }}" alt="Professor 1" width="400" height="300">
    <p>25/11/2026 - 16:00</p>
    <p><strong>Treino de Braço - Prof João</strong></p>
    <img src="{{ asset('imagens/area-aluno/image 1.png') }}" alt="Professor 2" width="400" height="300">
    <p>28/11/2026 - 14:00</p>
    <p><strong>Treino de Perna - Prof Cristiano Ronaldo</strong></p>
    <img src="{{ asset('imagens/area-aluno/image 1.png') }}" alt="Professor 3" width="400" height="300">
    <p>05/12/2026 - 09:30</p>
    <p><strong>Cardio 20:20 - Prof Aldo</strong></p>


<form method="POST" action="{{ route('logout.aluno') }}">
    @csrf
    <button type="submit">Sair</button>
</form>

</body>
</html>