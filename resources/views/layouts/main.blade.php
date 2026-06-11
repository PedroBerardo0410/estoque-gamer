<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque Gamer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="/css/styles.css">
</head>

<body>

    <div class="app">

        <aside class="sidebar">
            <div class="brand">
                <i class="bi bi-controller"></i>
                <span>Estoque Gamer</span>
            </div>

            <nav class="menu">
                <a href="{{ route('produtos.index') }}">
                    <i class="bi bi-box-seam"></i> Produtos
                </a>

                @auth
                    <a href="{{ route('produtos.create') }}">
                        <i class="bi bi-plus-square"></i> Novo Produto
                    </a>

                    <a href="{{ route('movimentacoes.index') }}">
                        <i class="bi bi-arrow-left-right"></i> Movimentações
                    </a>
                @endauth

                @guest
                    <a href="/login">
                        <i class="bi bi-person"></i> Entrar
                    </a>

                    <a href="/register">
                        <i class="bi bi-person-plus"></i> Cadastrar
                    </a>
                @endguest
            </nav>

            @auth
                <div class="logout-box">
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit">
                            <i class="bi bi-box-arrow-left"></i> Sair
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        <main class="content">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
