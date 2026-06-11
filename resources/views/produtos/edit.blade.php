@extends('layouts.main')

@section('content')

<div class="mb-4">
    <a href="{{ route('produtos.show', $produto->id) }}" class="btn btn-outline-gamer">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<h1 class="page-title">Editar Produto</h1>
<p class="page-subtitle">Altere as informações do produto cadastrado.</p>

<div class="form-box">
    <form action="{{ route('produtos.update', $produto->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nome do produto</label>
                <input
                    type="text"
                    name="nome"
                    class="form-control"
                    value="{{ $produto->nome }}"
                    required
                >
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-select" required>
                    <option value="">Selecione</option>

                    <option value="Console" {{ $produto->categoria == 'Console' ? 'selected' : '' }}>
                        Console
                    </option>

                    <option value="Jogo" {{ $produto->categoria == 'Jogo' ? 'selected' : '' }}>
                        Jogo
                    </option>

                    <option value="Periférico" {{ $produto->categoria == 'Periférico' ? 'selected' : '' }}>
                        Periférico
                    </option>

                    <option value="Acessório" {{ $produto->categoria == 'Acessório' ? 'selected' : '' }}>
                        Acessório
                    </option>

                    <option value="Hardware" {{ $produto->categoria == 'Hardware' ? 'selected' : '' }}>
                        Hardware
                    </option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Fabricante</label>
                <input
                    type="text"
                    name="fabricante"
                    class="form-control"
                    value="{{ $produto->fabricante }}"
                    required
                >
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Preço</label>
                <input
                    type="number"
                    step="0.01"
                    name="preco"
                    class="form-control"
                    value="{{ $produto->preco }}"
                    required
                >
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Estoque</label>
                <input
                    type="number"
                    name="estoque"
                    class="form-control"
                    value="{{ $produto->estoque }}"
                    required
                >
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Imagem atual</label>

                <div class="mb-3">
                    @if($produto->imagem)
                        <img
                            src="/storage/{{ $produto->imagem }}"
                            alt="{{ $produto->nome }}"
                            style="max-width: 220px; border-radius: 10px;"
                        >
                    @else
                        <p class="page-subtitle">Este produto ainda não possui imagem.</p>
                    @endif
                </div>

                <label class="form-label">Nova imagem</label>
                <input type="file" name="imagem" class="form-control">
                <small class="text-secondary">
                    Se não escolher uma nova imagem, a imagem atual será mantida.
                </small>
            </div>
        </div>

        <button type="submit" class="btn btn-gamer">
            <i class="bi bi-save"></i> Atualizar Produto
        </button>
    </form>
</div>

@endsection
