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
        <h1>Novo Produto</h1>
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

        <form class="form-card" action="{{ route('produtos.store') }}" method="POST">
            @csrf

            <div class="form-topo-produto">
                <div>
                    <h2>Cadastrar Novo Produto</h2>
                    <p>Preencha as informações do produto para disponibilizá-lo no sistema.</p>
                </div>
            </div>

            <div class="bloco-formulario">
                <h3 class="subtitulo-formulario">Dados do produto</h3>

                <div class="campo-form">
                    <label for="nome">Nome do produto</label>
                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        value="{{ old('nome') }}"
                        required
                        placeholder="Ex.: Camiseta básica"
                    >
                </div>

                <div class="campo-form">
                    <label for="descricao">Descrição</label>
                    <textarea
                        id="descricao"
                        name="descricao"
                        rows="4"
                        placeholder="Descreva o produto, características, tamanho, cor, etc."
                    >{{ old('descricao') }}</textarea>
                </div>

                <div class="campo-grid">
                    <div class="campo-form">
                        <label for="preco">Preço (R$)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            id="preco"
                            name="preco"
                            value="{{ old('preco') }}"
                            required
                            placeholder="0,00"
                        >
                    </div>

                    <div class="campo-form">
                        <label for="estoque">Quantidade em estoque</label>
                        <input
                            type="number"
                            min="0"
                            id="estoque"
                            name="estoque"
                            value="{{ old('estoque', 0) }}"
                            required
                            placeholder="0"
                        >
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('produtos.index') }}" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Salvar Produto</button>
            </div>
        </form>

    </div>

    <script>
        const precoInput = document.getElementById('preco');

        precoInput.addEventListener('blur', function () {
            if (this.value !== '') {
                const valor = parseFloat(this.value.replace(',', '.'));
                if (!isNaN(valor)) {
                    this.value = valor.toFixed(2);
                }
            }
        });
    </script>
</body>
</html>
