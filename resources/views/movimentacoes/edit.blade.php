@extends('layouts.main')

@section('content')

<div class="mb-4">
    <a href="{{ route('movimentacoes.index') }}" class="btn btn-outline-gamer">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<h1 class="page-title">Editar Movimentação</h1>
<p class="page-subtitle">Altere uma entrada ou saída de estoque.</p>

<div class="form-box">
    <form action="{{ route('movimentacoes.update', $movimentacao->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Produto</label>

                <select name="produto_id" class="form-select" required>
                    <option value="">Selecione um produto</option>

                    @foreach($produtos as $produto)
                        <option value="{{ $produto->id }}" {{ $movimentacao->produto_id == $produto->id ? 'selected' : '' }}>
                            {{ $produto->nome }} - Estoque atual: {{ $produto->estoque }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Tipo</label>

                <select name="tipo" class="form-select" required>
                    <option value="">Selecione</option>

                    <option value="Entrada" {{ $movimentacao->tipo == 'Entrada' ? 'selected' : '' }}>
                        Entrada
                    </option>

                    <option value="Saída" {{ $movimentacao->tipo == 'Saída' ? 'selected' : '' }}>
                        Saída
                    </option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Quantidade</label>
                <input
                    type="number"
                    name="quantidade"
                    class="form-control"
                    value="{{ $movimentacao->quantidade }}"
                    required
                >
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Data da movimentação</label>
                <input
                    type="date"
                    name="data_movimentacao"
                    class="form-control"
                    value="{{ $movimentacao->data_movimentacao }}"
                    required
                >
            </div>
        </div>

        <button type="submit" class="btn btn-gamer">
            <i class="bi bi-save"></i> Atualizar Movimentação
        </button>
    </form>
</div>

@endsection
