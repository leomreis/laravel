<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="titulo1">
        <h1>Editar Produto</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'produtos'])

    <div class="page-container-sm">

        @if($errors->any())
            <div class="mensagem-erro">
                <ul>
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="form-card" action="{{ route('produtos.update', $produto->id) }}" method="POST">
            @csrf
            @method('PUT')
            <h2>Editando: {{ $produto->nome }}</h2>

            <div class="campo-form">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome"
                    value="{{ old('nome', $produto->nome) }}" required>
            </div>

            <div class="campo-form">
                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao">{{ old('descricao', $produto->descricao) }}</textarea>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="preco">Preço (R$):</label>
                    <input type="number" step="0.01" id="preco" name="preco"
                        value="{{ old('preco', $produto->preco) }}" required>
                </div>
                <div class="campo-form">
                    <label for="estoque">Estoque:</label>
                    <input type="number" id="estoque" name="estoque"
                        value="{{ old('estoque', $produto->estoque) }}" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('produtos.index') }}" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Atualizar Produto</button>
            </div>
        </form>

    </div>
</body>
</html>
