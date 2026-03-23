<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="titulo1">
        <h1>Novo Cliente</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'clientes'])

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

        <form class="form-card" action="/clientes" method="POST">
            @csrf
            <h2>Cadastrar Novo Cliente</h2>

            <div class="campo-form">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required>
            </div>

            <div class="campo-form">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="campo-form">
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" value="{{ old('telefone') }}">
            </div>

            <div class="form-actions">
                <a href="/clientes" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Salvar Cliente</button>
            </div>
        </form>

    </div>
</body>
</html>
