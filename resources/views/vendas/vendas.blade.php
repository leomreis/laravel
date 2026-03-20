<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendas</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

<body>
    <div class="titulo1">
        <h1>Área de Vendas</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'vendas'])

    <div style="padding: 20px;">
        <h2>Cadastrar Nova Venda</h2>

        <form action="/vendas" method="POST">
            @csrf

            <label for="cliente_id">Cliente:</label><br>
            <select name="cliente_id" id="cliente_id" required>
                <option value="">Selecione um cliente</option>
                @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                @endforeach
            </select>
            <br><br>

            <label for="produto">Produto/Serviço:</label><br>
            <input type="text" name="produto" id="produto" required>
            <br><br>

            <label for="valor">Valor:</label><br>
            <input type="number" step="0.01" name="valor" id="valor" required>
            <br><br>

            <label for="data_venda">Data da Venda:</label><br>
            <input type="date" name="data_venda" id="data_venda" required>
            <br><br>

            <label for="status">Status:</label><br>
            <select name="status" id="status" required>
                <option value="Pendente">Pendente</option>
                <option value="Pago">Pago</option>
                <option value="Cancelado">Cancelado</option>
            </select>
            <br><br>

            <label for="observacao">Observação:</label><br>
            <textarea name="observacao" id="observacao"></textarea>
            <br><br>

            <button type="submit">Salvar Venda</button>
        </form>

        <hr><br>

        <h2>Lista de Vendas</h2>

        <div class="table-container">
            <table class="tabela1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Produto</th>
                        <th>Valor</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Observação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendas as $venda)
                    <tr>
                        <td>{{ $venda->id }}</td>
                        <td>{{ $venda->cliente->nome }}</td>
                        <td>{{ $venda->produto }}</td>
                        <td>R$ {{ number_format($venda->valor, 2, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($venda->data_venda)->format('d/m/Y') }}</td>
                        <td>{{ $venda->status }}</td>
                        <td>{{ $venda->observacao }}</td>
                        <td>
                            <form action="/vendas/{{ $venda->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-excluir">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
