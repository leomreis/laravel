<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <link rel="stylesheet" href=" {{ asset('css/estilos.css') }}">

</head>

<body>
    <div class="titulo1">
        <h1>Meus Clientes</h1>
    </div>
    <table border="2" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
            <tr>
                <td>{{ $cliente->id }}</td>
                <td>{{ $cliente->nome }}</td>
                <td>{{ $cliente->email }}</td>
                <td>{{ $cliente->telefone }}</td>
                <td>
                    <table>
                        <a href="/clientes/{{ $cliente->id }}/editar">
                            <button>Editar</button>
                        </a>
                        <form action="/clientes/{{ $cliente->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Excluir</button>
                        </form>
                    </table>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <a href="/clientes/novo">
        <button style="margin-bottom: 15px; padding: 10px; cursor: pointer;">Adicionar Novo Cliente</button>
    </a>
</body>

</html>
