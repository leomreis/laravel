<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Cliente</title>
</head>

<body>
    <h1>Cadastrar Novo Cliente</h1>
    <form action="/clientes" method="POST">
        @csrf
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="email">E-mail</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="telefone">Telefone</label><br>
        <input type="text" id="telefone" name="telefone"><br><br>

        <button type="submit">Salvar Cliente</button>
    </form>
    <br>
    <a href="/clientes">Voltar para a Lista</a>
</body>

</html>
