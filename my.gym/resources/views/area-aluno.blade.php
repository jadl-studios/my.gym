<!DOCTYPE html>
<html lang="pt BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Aluno - my.gym</title>
</head>
<body>
    <img src="image 1.jpg" alt="Descrição da imagem" width="400" height="300">
    <img src="image 1.jpg" alt="Descrição da imagem" width="400" height="300">
    <button type="submit">Planilhas</button> <button type="submit">Mensalidades</button> <button type="submit">Professores</button> <button type="submit">Aulas</button>

    <h4><strong>Studio SENAIFit</strong></h4>
    <img src="image 1.jpg" alt="Descrição da imagem" width="400" height="300"> <p><strong>Nome do aluno: Cristiano Ronaldo</strong></p>
    <p><strong>Modalidades:</strong></p>
    <ul>
        <p><li>Musculação</li></p>
    </ul>
    <h4><strong>Agendamentos</strong></h4>
    <button type="submit">Conferir mensalidades</button>

    <img src="image 1.jpg" alt="Descrição da imagem" width="400" height="300">
    <p>25/11/2026 - 16:00</p>
    <p><strong>Treino de Braço - Prof João</strong></p>
    <img src="image 1.jpg" alt="Descrição da imagem" width="400" height="300">
    <p>28/11/2026 - 14:00</p>
    <p><strong>Treino de Perna - Prof Laura</strong></p>
    <img src="image 1.jpg" alt="Descrição da imagem" width="400" height="300">
    <p>05/12/2026 - 09:30</p>
    <p><strong>Cardio 20:20 - Prof Aldo</strong></p>

    <h1>Bem-vindo, {{ session('usuario_logado.nome') }}</h1>

<form method="POST" action="{{ route('logout.aluno') }}">
    @csrf
    <button type="submit">Sair</button>
</form>

</body>
</html>