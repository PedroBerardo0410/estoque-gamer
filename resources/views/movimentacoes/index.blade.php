@extends('layouts.main')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Movimentações</h1>
        <p class="page-subtitle">Entradas e saídas registradas no estoque.</p>
    </div>

    <a href="{{ route('movimentacoes.create') }}" class="btn btn-gamer">
        <i class="bi bi-plus-circle"></i> Nova Movimentação
    </a>
</div>

<table class="table table-gamer">
    <thead>
        <tr>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Quantidade</th>
            <th>Data</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        @forelse($movimentacoes as $movimentacao)
            <tr>
                <td>{{ $movimentacao->produto->nome }}</td>
                <td>{{ $movimentacao->tipo }}</td>
                <td>{{ $movimentacao->quantidade }}</td>
                <td>{{ date('d/m/Y', strtotime($movimentacao->data_movimentacao)) }}</td>

                <td>
                    <a href="{{ route('movimentacoes.edit', $movimentacao->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Editar
                    </a>

                    <form
                        action="{{ route('movimentacoes.destroy', $movimentacao->id) }}"
                        method="POST"
                        style="display: inline-block;"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Deseja excluir esta movimentação?')"
                        >
                            <i class="bi bi-trash"></i> Excluir
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Nenhuma movimentação cadastrada.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
