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

    <div class="page-container">

        <form class="form-card" action="/vendas" method="POST">
            @csrf
            <h2>Nova Venda</h2>

            @if(session('success'))
                <div class="mensagem-sucesso">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="mensagem-erro">{{ session('error') }}</div>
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

            <div class="campo-grid" style="grid-template-columns: 2fr 1fr 1fr; margin-bottom: 14px;">
                <div class="campo-form">
                    <label for="cliente_id">Cliente:</label>
                    <select name="cliente_id" id="cliente_id" required>
                        <option value="">Selecione um cliente</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo-form">
                    <label for="data_venda">Data:</label>
                    <input type="date" name="data_venda" id="data_venda" value="{{ old('data_venda', date('Y-m-d')) }}" required>
                </div>

                <div class="campo-form">
                    <label for="status">Status:</label>
                    <select name="status" id="status" required>
                        <option value="Pendente" {{ old('status') == 'Pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="Pago" {{ old('status') == 'Pago' ? 'selected' : '' }}>Pago</option>
                        <option value="Cancelado" {{ old('status') == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                </div>
            </div>

            <div class="campo-form" style="margin-bottom: 20px;">
                <label for="observacao">Observação:</label>
                <textarea name="observacao" id="observacao" rows="2" style="resize: vertical;">{{ old('observacao') }}</textarea>
            </div>

            <div style="font-size: 12px; font-weight: 700; color: #615bbc; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">
                Produtos
            </div>

            <div class="itens-header">
                <span>Produto</span>
                <span>Quantidade</span>
                <span>Subtotal</span>
                <span></span>
            </div>

            <div id="itens-venda"></div>

            <button type="button" class="btn-add-linha" onclick="adicionarItem()">
                + Adicionar produto
            </button>

            <div class="venda-rodape">
                <div class="venda-total">
                    Total: <span id="total-geral">R$ 0,00</span>
                </div>
                <button type="submit" class="btn-salvar">Salvar Venda</button>
            </div>
        </form>

        <h2 style="font-size: 18px; font-weight: 700; color: #1f2d3d; margin-bottom: 12px;">
            Vendas Cadastradas
        </h2>

        <div class="table-container">
            <table class="tabela1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Produtos</th>
                        <th>Total</th>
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
                                    <div style="font-size: 12px; line-height: 1.8;">
                                        {{ $item->produto->nome }}
                                        × {{ $item->quantidade }}
                                        — R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                                    </div>
                                @endforeach
                            </td>
                            <td><strong>R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</strong></td>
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
                            <td>{{ $venda->observacao ?? '—' }}</td>
                            <td>
                                <div class="acoes">
                                    <form action="/vendas/{{ $venda->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-excluir" onclick="return confirm('Excluir esta venda?')">
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    @php
        $produtosJson = $produtos->map(function ($p) {
            return [
                'id' => $p->id,
                'nome' => $p->nome,
                'preco' => $p->preco,
                'estoque' => $p->estoque,
            ];
        })->values();
    @endphp

    <script>
        let indice = 0;

        const produtos = @json($produtosJson);

        function formatarReais(valor) {
            return 'R$ ' + Number(valor).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function atualizarTotal() {
            let total = 0;

            document.querySelectorAll('.item-subtotal').forEach(function (el) {
                const val = parseFloat(el.dataset.valor || 0);
                total += val;
            });

            document.getElementById('total-geral').textContent = formatarReais(total);
        }

        function atualizarSubtotal(index) {
            const select = document.getElementById('produto_' + index);
            const qtdInput = document.getElementById('qtd_' + index);
            const sub = document.getElementById('sub_' + index);

            if (!select || !qtdInput || !sub) return;

            const produtoId = parseInt(select.value);
            const qtd = parseFloat(qtdInput.value) || 0;
            const produto = produtos.find(function (p) {
                return parseInt(p.id) === produtoId;
            });

            const preco = produto ? parseFloat(produto.preco) : 0;
            const subtotal = preco * qtd;

            sub.value = subtotal > 0 ? formatarReais(subtotal) : '';
            sub.dataset.valor = subtotal;

            atualizarTotal();
        }

        function adicionarItem() {
            const container = document.getElementById('itens-venda');
            const div = document.createElement('div');

            div.classList.add('item-linha');
            div.id = 'item_' + indice;

            const opcoes = produtos.map(function (p) {
                return `<option value="${p.id}">${p.nome} — R$ ${parseFloat(p.preco).toFixed(2).replace('.', ',')} (est: ${p.estoque})</option>`;
            }).join('');

            div.innerHTML = `
                <select id="produto_${indice}" name="itens[${indice}][produto_id]" required onchange="atualizarSubtotal(${indice})">
                    <option value="">Selecione um produto</option>
                    ${opcoes}
                </select>

                <input type="number" id="qtd_${indice}" name="itens[${indice}][quantidade]" min="1" value="1" required oninput="atualizarSubtotal(${indice})">

                <input type="text" id="sub_${indice}" class="item-subtotal" readonly data-valor="0" placeholder="—">

                <button type="button" class="btn-remover-linha" onclick="removerItem('item_${indice}')">×</button>
            `;

            container.appendChild(div);
            indice++;
            atualizarTotal();
        }

        function removerItem(id) {
            const itens = document.querySelectorAll('.item-linha');

            if (itens.length <= 1) {
                alert('A venda precisa ter pelo menos um produto.');
                return;
            }

            const item = document.getElementById(id);
            if (item) {
                item.remove();
            }

            atualizarTotal();
        }

        adicionarItem();
    </script>
</body>
</html>
