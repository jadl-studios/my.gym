<!DOCTYPE html>
<html lang="pt BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <link rel="stylesheet" href="area-professor.blade.css">

    <title>Área do Professor - my.gym</title>
</head>
<body>
     <img src="/workspaces/my.gym/my.gym/public/imagens/area-professor/image 4.png" alt="Logo" width="400" height="300">
    <br><br>
     <img src="/workspaces/my.gym/my.gym/public/imagens/area-professor/image 1.png" alt="Foto do professor perfil" width="400" height="300">
    <button type="submit">Alunos</button> <button type="submit">Mensalidades</button> <button type="submit">Modalidades</button> <button type="submit">Aulas</button>

    <h4><strong>Studio SENAIFit</strong></h4>
     <img src="/workspaces/my.gym/my.gym/public/imagens/area-professor/image 1.png" alt="foto do professor" width="400" height="300">
    <p><strong>Modalidades:</strong></p>
    <ul>
        <p><li>Judô</li></p>
     <p><li>Musculação</li></p>
        <p><li>Jump</li></p>
    </ul>
    <h4><strong>Agendamentos</strong></h4>
    <button type="submit">Conferir mensalidades</button>
    <br><br>
    <img src="/workspaces/my.gym/my.gym/public/imagens/area-professor/image 1.png" alt="Aluno 1" width="400" height="300">
    <p>25/11/2026 - 16:00</p>
    <p><strong>Treino de Braço - Miguel R.</strong></p>
    <img src="/workspaces/my.gym/my.gym/public/imagens/area-professor/image 1.png" alt="Aluno 2" width="400" height="300">
    <p>28/11/2026 - 14:00</p>
    <p><strong>Treino de Perna - Claudia G.</strong></p>
    <img src="/workspaces/my.gym/my.gym/public/imagens/area-professor/image 1.png" alt="Aluno 3" width="400" height="300">
    <p>05/12/2026 - 09:30</p>
    <p><strong>Judô - Michael V.</strong></p>
    <p><strong>Basquete - Lebrom James.</strong></p>
    <p><strong>Futebol - Neymar.</strong></p>

    <h1>Bem-vindo, {{ session('usuario_logado.nome') }}</h1>

<form method="POST" action="{{ route('logout.professor') }}">
    @csrf
    <button type="submit">Sair</button>
</form>

</body>
</html>