@extends('layouts.main')

@section('content')
    <div class="mb-4">
        <a href="{{ route('produtos.index') }}" class="btn btn-outline-gamer">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="detalhe-img-box">
                @if ($produto->imagem)
                    <img src="/storage/{{ $produto->imagem }}" class="detalhe-img" alt="{{ $produto->nome }}">
                @else
                    <img src="/img/sem-imagem.png" class="detalhe-img" alt="Sem imagem">
                @endif
            </div>
        </div>

        <div class="col-md-7">
            <div class="dashboard-card">
                <span class="badge badge-gamer mb-3">
                    {{ $produto->categoria }}
                </span>

                <h1 class="page-title">{{ $produto->nome }}</h1>
                <p class="page-subtitle">Informações completas do produto.</p>

                <p><strong>Fabricante:</strong> {{ $produto->fabricante }}</p>

                <p class="preco">
                    R$ {{ number_format($produto->preco, 2, ',', '.') }}
                </p>

                <p>
                    <strong>Estoque atual:</strong>

                    @if ($produto->estoque <= 5)
                        <span class="estoque-baixo">{{ $produto->estoque }} unidades</span>
                    @else
                        <span class="estoque-ok">{{ $produto->estoque }} unidades</span>
                    @endif
                </p>

                @auth
                    <div class="d-flex gap-2 mt-4 flex-wrap">
                        <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>

                        <a href="{{ route('movimentacoes.create', ['produto_id' => $produto->id]) }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left-right"></i> Movimentar
                        </a>

                        <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Deseja excluir este produto?')">
                                <i class="bi bi-trash"></i> Excluir
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h2>Histórico de movimentações</h2>

        <table class="table table-gamer mt-3">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Data</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produto->movimentacoes as $movimentacao)
                    <tr>
                        <td>{{ $movimentacao->tipo }}</td>
                        <td>{{ $movimentacao->quantidade }}</td>
                        <td>{{ date('d/m/Y', strtotime($movimentacao->data_movimentacao)) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Nenhuma movimentação registrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
