@extends('layouts.main')

@section('content')

<h1 class="page-title">Cadastrar Produto</h1>
<p class="page-subtitle">Adicione um novo item ao estoque da loja gamer.</p>

<div class="form-box">
    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nome do produto</label>
                <input type="text" name="nome" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-select" required>
                    <option value="">Selecione</option>
                    <option value="Console">Console</option>
                    <option value="Jogo">Jogo</option>
                    <option value="Periférico">Periférico</option>
                    <option value="Acessório">Acessório</option>
                    <option value="Hardware">Hardware</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Fabricante</label>
                <input type="text" name="fabricante" class="form-control" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Preço</label>
                <input type="number" step="0.01" name="preco" class="form-control" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Estoque</label>
                <input type="number" name="estoque" class="form-control" required>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Imagem do produto</label>
                <input type="file" name="imagem" class="form-control">
            </div>
        </div>

        <button type="submit" class="btn btn-gamer">
            <i class="bi bi-save"></i> Salvar Produto
        </button>
    </form>
</div>

@endsection
