<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Produto</title>
    <link rel="stylesheet" href="{{ asset('css/produtos-create.css') }}">
</head>
<body>
    <div class="titulo-produto">
        <h1>Cadastrar Produto</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'produtos'])

    <div class="produto-create-container">
        @if ($errors->any())
            <div class="mensagem-erro">
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="produto-create-form" action="{{ route('produtos.store') }}" method="POST">
            @csrf

            <div class="campo-form">
                <label for="nome">Nome:</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome') }}">
            </div>

            <div class="campo-form">
                <label for="descricao">Descrição:</label>
                <textarea name="descricao" id="descricao">{{ old('descricao') }}</textarea>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="preco">Preço:</label>
                    <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco') }}">
                </div>

                <div class="campo-form">
                    <label for="estoque">Estoque:</label>
                    <input type="number" name="estoque" id="estoque" value="{{ old('estoque') }}">
                </div>
            </div>

            <div class="acoes-form">
                <button type="submit" class="btn-salvar-produto">Salvar Produto</button>
            </div>
        </form>
    </div>
</body>
</html>
