<!DOCTYPE html>
<html lang="pt BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="shortcut icon" href="Logo.png" type="image/x-icon">

    <title>my.gym</title>
</head>
<body>
    <header>
        <img src="{{ asset('imagens/home/Logo.png') }}" alt="Logo" width="250" height="400">
        
    <a href="{{ route('login.aluno') }}">
     <button type="submit">Login Aluno</button>
    </a>

    <a href="{{ route('login.professor') }}">
     <button type="submit">Login Professor</button>
    </a>

    <br> <br>
    </header>

  <main>
    <img src="/workspaces/my.gym/my.gym/public/imagens/home/image 1.png" alt="Logo" width="250" height="400">
        <h1><strong>Sua saúde guiada por quem entende de verdade.</strong></h1>
     <a href="{{ route('login.aluno') }}">
         <button type="submit">Quero saber mais!</button>
     </a>

        <h2><strong>O treino é só o primeiro passo.</strong></h2>
        <p>Na my.gym, você tem tudo para cuidar do seu bem-estar e ficar bem por inteiro.</p>

        <img src="/workspaces/my.gym/my.gym/public/imagens/home/image 2.png" alt="foto pessoa 1" width="400" height="300">
        <p><strong>o ego na recepção, traga apenas a vontade</strong></p>
        <p>Nossa infraestrutura magnifica</p>
        <a href="{{ route('login.aluno') }}">
            <button type="submit"> __> </button>
        </a>

        <img src="/workspaces/my.gym/my.gym/public/imagens/home/image 3.png" alt="foto pessoa 2" width="400" height="300">
        <p><strong>Resultados não ligam para a sua falta de tempo</strong></p>
        <p>Acompanhamento personalizado</p>
        <a href="{{ route('login.aluno') }}">
            <button type="submit"> __> </button>
        </a>

        <img src="/workspaces/my.gym/my.gym/public/imagens/home/image 4.png" alt="foto pessoa 3" width="400" height="300">
        <p><strong>Para quem gosta de quebrar limites</strong></p>
        <p>Sem treino “fofo, para de ser preguiçoso”</p>
        <a href="{{ route('login.aluno') }}">
            <button type="submit"> __> </button>
        </a>

        <a href="{{ route('login.aluno') }}">
            <button type="submit">Quero saber mais!</button>
        </a>
    </main>

    <footer>
        <h3>Pra quem faz acontecer.</h3>
        <button type="button" class="social-button Instagram" aria-label="pagina do Instagram">Instagram</button>
     <button type="button" class="social-button GitHub" aria-label=" contato GitHub">GitHub</button>
     <button type="button" class="social-button whatsapp" aria-label=" contato whatsapp">whatsapp</button>
        <img src="/workspaces/my.gym/my.gym/public/imagens/home/Logo 2.png" alt="foto 3" width="400" height="300"> <p> ©™ Todos os direitos reservados.</p>

    </footer>

</body>
</html>