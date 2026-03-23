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

    <div class="vendas-container">
        <h2>Cadastrar Nova Venda</h2>

        @if(session('success'))
        <div class="mensagem-sucesso">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mensagem-erro">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mensagem-erro">
            <ul>
                @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form class="boxForm" action="/vendas" method="POST">
            @csrf

            <div class="campo-form">
                <label for="cliente_id">Cliente:</label>
                <select name="cliente_id" id="cliente_id" required>
                    <option value="">Selecione um cliente</option>
                    @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                    @endforeach
                </select>
            </div>

            <div class="campo-form">
                <label for="data_venda">Data da Venda:</label>
                <input type="date" name="data_venda" id="data_venda" required>
            </div>

            <div class="campo-form">
                <label for="status">Status:</label>
                <select name="status" id="status" required>
                    <option value="Pendente">Pendente</option>
                    <option value="Pago">Pago</option>
                    <option value="Cancelado">Cancelado</option>
                </select>
            </div>

            <div class="campo-form">
                <label for="observacao">Observação:</label>
                <textarea name="observacao" id="observacao" rows="4"></textarea>
            </div>

            <h3>Produtos da Venda</h3>

            <div id="itens-venda">
                <div class="item-venda linha-item">
                    <div class="campo-form">
                        <label>Produto:</label>
                        <select name="itens[0][produto_id]" required>
                            <option value="">Selecione um produto</option>
                            @foreach($produtos as $produto)
                            <option value="{{ $produto->id }}">
                                {{ $produto->nome }} - R$ {{ number_format($produto->preco, 2, ',', '.') }} - Estoque: {{ $produto->estoque }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="campo-form">
                        <label>Quantidade:</label>
                        <input type="number" name="itens[0][quantidade]" min="1" required>
                    </div>

                    <div class="campo-form campo-remover">
                        <label>&nbsp;</label>
                        <button type="button" class="btn-remover-item" onclick="removerItem(this)">Remover</button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn-adicionar-item" onclick="adicionarItem()">+ Adicionar Produto</button>
            <button type="submit" class="btn-salvar">Salvar Venda</button>
        </form>

        <hr class="divisor-vendas">

        <h2>Lista de Vendas</h2>

        <div class="tabela-container">
            <table class="tabela1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Produtos</th>
                        <th>Valor Total</th>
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
                        <td>
                            @foreach($venda->itens as $item)
                            <div>
                                {{ $item->produto->nome }} -
                                Qtd: {{ $item->quantidade }} -
                                Unit: R$ {{ number_format($item->preco_unitario, 2, ',', '.') }} -
                                Subtotal: R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                            </div>
                            @endforeach
                        </td>
                        <td>R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($venda->data_venda)->format('d/m/Y') }}</td>
                        <td>
                            @if($venda->status == 'Pago')
                            <span class="status-pago">Pago</span>
                            @elseif($venda->status == 'Pendente')
                            <span class="status-pendente">Pendente</span>
                            @elseif($venda->status == 'Cancelado')
                            <span class="status-cancelado">Cancelado</span>
                            @else
                            <span>{{ $venda->status }}</span>
                            @endif
                        </td>
                        <td>{{ $venda->observacao }}</td>
                        <td>
                            <div class="acoes">
                                <form action="/vendas/{{ $venda->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-excluir">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let indiceItem = 1;

        function adicionarItem() {
            const container = document.getElementById('itens-venda');

            const novoItem = document.createElement('div');
            novoItem.classList.add('item-venda', 'linha-item');

            novoItem.innerHTML = `
                <div class="campo-form">
                    <label>Produto:</label>
                    <select name="itens[${indiceItem}][produto_id]" required>
                        <option value="">Selecione um produto</option>
                        @foreach($produtos as $produto)
                            <option value="{{ $produto->id }}">
                                {{ $produto->nome }} - R$ {{ number_format($produto->preco, 2, ',', '.') }} - Estoque: {{ $produto->estoque }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo-form">
                    <label>Quantidade:</label>
                    <input type="number" name="itens[${indiceItem}][quantidade]" min="1" required>
                </div>

                <div class="campo-form campo-remover">
                    <label>&nbsp;</label>
                    <button type="button" class="btn-remover-item" onclick="removerItem(this)">Remover</button>
                </div>
            `;

            container.appendChild(novoItem);
            indiceItem++;
        }

        function removerItem(botao) {
            const itens = document.querySelectorAll('.linha-item');

            if (itens.length > 1) {
                botao.closest('.linha-item').remove();
            } else {
                alert('A venda precisa ter pelo menos um produto.');
            }
        }
    </script>
</body>

</html>
