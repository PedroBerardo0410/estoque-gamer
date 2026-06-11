@extends('layouts.main')

@section('content')

<div class="mb-4">
    <a href="{{ route('produtos.index') }}" class="btn btn-outline-gamer">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<h1 class="page-title">Nova Movimentação</h1>
<p class="page-subtitle">Registre uma entrada ou saída de produto no estoque.</p>

<div class="form-box">
    <form action="{{ route('movimentacoes.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Produto</label>

                <select name="produto_id" class="form-select" required>
                    <option value="">Selecione um produto</option>

                    @foreach($produtos as $produto)
                        <option
                            value="{{ $produto->id }}"
                            {{ request('produto_id') == $produto->id ? 'selected' : '' }}
                        >
                            {{ $produto->nome }} - Estoque atual: {{ $produto->estoque }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Tipo da movimentação</label>

                <select name="tipo" class="form-select" required>
                    <option value="">Selecione</option>
                    <option value="Entrada">Entrada</option>
                    <option value="Saída">Saída</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Quantidade</label>
                <input
                    type="number"
                    name="quantidade"
                    class="form-control"
                    min="1"
                    required
                >
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Data da movimentação</label>
                <input
                    type="date"
                    name="data_movimentacao"
                    class="form-control"
                    required
                >
            </div>
        </div>

        <button type="submit" class="btn btn-gamer">
            <i class="bi bi-save"></i> Registrar Movimentação
        </button>
    </form>
</div>

@endsection
