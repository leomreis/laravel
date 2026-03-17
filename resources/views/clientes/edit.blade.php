<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
</head>
<body>
    <h1>Editar Cliente: {{ $cliente->nome }}</h1>
    <form action="/clientes/{{ $cliente->id }}" method="POST">
        @csrf
        @method('PUT')
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" value="{{ $cliente->nome }}">
        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" value="{{ $cliente->email }}">
        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" id="telefone" value="{{ $cliente->telefone }}">
        <button type="submit">Atualizar</button>
    </form>
    <br>
    <a href="/clientes">Cancelar e Voltar</a>
</body>
</html>
