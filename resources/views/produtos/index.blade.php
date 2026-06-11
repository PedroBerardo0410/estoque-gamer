@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">Painel de Estoque</h1>
            <p class="page-subtitle">Controle simples de produtos gamer da loja.</p>
        </div>

        @auth
            <a href="{{ route('produtos.create') }}" class="btn btn-gamer">
                <i class="bi bi-plus-circle"></i> Novo Produto
            </a>
        @endauth
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="dashboard-card">
                <h3>Total de Produtos</h3>
                <p>{{ $produtos->count() }}</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="dashboard-card">
                <h3>Itens em Estoque</h3>
                <p>{{ $produtos->sum('estoque') }}</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="dashboard-card">
                <h3>Estoque Baixo</h3>
                <p>{{ $produtos->where('estoque', '<=', 5)->count() }}</p>
            </div>
        </div>
    </div>

    <h2 class="mb-3">Produtos cadastrados</h2>

    <div class="row">
        @forelse($produtos as $produto)
            <div class="col-md-4 mb-4">
                <div class="card-produto">

                    <div class="img-box">
                        @if ($produto->imagem)
                            <img src="/storage/{{ $produto->imagem }}" alt="{{ $produto->nome }}">
                        @else
                            <img src="/img/sem-imagem.png" alt="Sem imagem">
                        @endif
                    </div>

                    <div class="card-body">
                        <span class="badge badge-gamer mb-2">
                            {{ $produto->categoria }}
                        </span>

                        <h5>{{ $produto->nome }}</h5>

                        <p>
                            <strong>Fabricante:</strong> {{ $produto->fabricante }}
                        </p>

                        <p class="preco">
                            R$ {{ number_format($produto->preco, 2, ',', '.') }}
                        </p>

                        <p>
                            <strong>Estoque:</strong>

                            @if ($produto->estoque <= 5)
                                <span class="estoque-baixo">{{ $produto->estoque }} unidades</span>
                            @else
                                <span class="estoque-ok">{{ $produto->estoque }} unidades</span>
                            @endif
                        </p>

                        <a href="{{ route('produtos.show', $produto->id) }}" class="btn btn-outline-gamer w-100 mt-2">
                            Ver detalhes
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="dashboard-card">
                    Nenhum produto cadastrado ainda.
                </div>
            </div>
        @endforelse
    </div>
@endsection
