<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Produto</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="titulo1">
        <h1>Cadastrar Produto</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'produtos'])

    <div style="padding: 20px;">
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produtos.store') }}" method="POST">
            @csrf

            <label for="nome">Nome:</label><br>
            <input type="text" name="nome" id="nome" value="{{ old('nome') }}">
            <br><br>

            <label for="descricao">Descrição:</label><br>
            <textarea name="descricao" id="descricao">{{ old('descricao') }}</textarea>
            <br><br>

            <label for="preco">Preço:</label><br>
            <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco') }}">
            <br><br>

            <label for="estoque">Estoque:</label><br>
            <input type="number" name="estoque" id="estoque" value="{{ old('estoque') }}">
            <br><br>

            <button type="submit">Salvar Produto</button>
        </form>
    </div>
</body>
</html>
