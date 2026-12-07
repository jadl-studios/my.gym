<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'my.gym')</title>
    <link rel="icon" href="{{ asset('imagens/home/Logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="topo">
        <a href="{{ route('home') }}"><img class="logo" src="{{ asset('imagens/home/Logo.png') }}" alt="my.gym"></a>

        <nav>
            @if (session('usuario_logado.tipo') === 'aluno')
                <a href="{{ route('area.aluno') }}">Início</a>
                <a href="{{ route('mensalidade') }}">Mensalidades</a>
                <a href="{{ route('professor') }}">Professores</a>
                <a href="{{ route('modalidade') }}">Modalidades</a>
                <a href="{{ route('agendamento') }}">Aulas</a>
            @elseif (session('usuario_logado.tipo') === 'professor')
                <a href="{{ route('area.professor') }}">Início</a>
                <a href="{{ route('aluno') }}">Alunos</a>
                <a href="{{ route('professor') }}">Professores</a>
                <a href="{{ route('mensalidade') }}">Mensalidades</a>
                <a href="{{ route('modalidade') }}">Modalidades</a>
                <a href="{{ route('agendamento') }}">Aulas</a>
            @else
                <a href="{{ route('plano') }}">Planos</a>
                <a href="{{ route('home') }}#sobre">Sobre nós</a>
                <a href="#contato">Contato</a>
                <a class="btn-borda" href="{{ route('login.professor') }}">Sou professor</a>
                <a class="btn" href="{{ route('login.aluno') }}">Login</a>
            @endif

            @if (session('usuario_logado'))
                <form method="POST" action="{{ route('logout.' . session('usuario_logado.tipo')) }}">
                    @csrf
                    <button class="btn-borda" type="submit">Sair</button>
                </form>
            @endif
        </nav>
    </header>

    <main>
        @if (session('sucesso'))
            <p class="alerta">{{ session('sucesso') }}</p>
        @endif

        @yield('conteudo')
    </main>

    <footer id="contato" class="rodape">
        <h2>Pra quem faz acontecer.</h2>
        <div class="rodape-linha">
            <nav>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('plano') }}">Planos</a>
                <a href="{{ route('login.aluno') }}">Login aluno</a>
                <a href="{{ route('login.professor') }}">Login professor</a>
            </nav>
            <div class="sociais">
                <a href="https://instagram.com" aria-label="Instagram">IG</a>
                <a href="https://github.com/jadl-studios/my.gym" aria-label="GitHub">GH</a>
                <a href="https://whatsapp.com" aria-label="WhatsApp">WA</a>
            </div>
        </div>
        <p><img src="{{ asset('imagens/home/Logo 2.png') }}" alt="my.gym"> ©™ Todos os direitos reservados.</p>
    </footer>
</body>
</html>
