<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="titulo1">
        <h1>Dashboard do Sistema</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'home'])

    @php
        function moeda($valor) {
            return 'R$ ' . number_format($valor, 2, ',', '.');
        }

        function statusClasse($status) {
            $status = mb_strtolower(trim($status));

            if ($status === 'pago') return 'status-pago';
            if ($status === 'pendente') return 'status-pendente';
            if ($status === 'cancelado') return 'status-cancelado';

            return 'badge';
        }
    @endphp

    <div class="page-container">

        <div class="dashboard-header">
            <div>
                <h2>Visão geral do sistema</h2>
                <p>Acompanhe vendas, estoque, clientes e desempenho em um só lugar.</p>
            </div>
        </div>

        <div class="dashboard-grid-cards">
            <div class="dash-card">
                <span class="dash-label">Clientes cadastrados</span>
                <strong class="dash-value">{{ $clientesTotal }}</strong>
                <small class="dash-helper">Total de clientes no sistema</small>
            </div>

            <div class="dash-card">
                <span class="dash-label">Produtos cadastrados</span>
                <strong class="dash-value">{{ $produtosTotal }}</strong>
                <small class="dash-helper">Produtos disponíveis no cadastro</small>
            </div>

            <div class="dash-card">
                <span class="dash-label">Vendas realizadas</span>
                <strong class="dash-value">{{ $vendasTotal }}</strong>
                <small class="dash-helper">Quantidade total de vendas</small>
            </div>

            <div class="dash-card destaque">
                <span class="dash-label">Faturamento total</span>
                <strong class="dash-value">{{ moeda($faturamentoTotal) }}</strong>
                <small class="dash-helper">Soma de todas as vendas</small>
            </div>
        </div>

        <div class="dashboard-grid-cards dashboard-grid-cards-sec">
            <div class="dash-card mini">
                <span class="dash-label">Vendas hoje</span>
                <strong class="dash-value">{{ $vendasHoje }}</strong>
            </div>

            <div class="dash-card mini">
                <span class="dash-label">Faturamento do mês</span>
                <strong class="dash-value">{{ moeda($faturamentoMes) }}</strong>
            </div>

            <div class="dash-card mini alerta">
                <span class="dash-label">Produtos sem estoque</span>
                <strong class="dash-value">{{ $produtosSemEstoque }}</strong>
            </div>

            <div class="dash-card mini aviso">
                <span class="dash-label">Estoque baixo</span>
                <strong class="dash-value">{{ $produtosEstoqueBaixo }}</strong>
            </div>
        </div>

        <div class="dashboard-grid-2 dashboard-grid-top">
            <div class="painel-dashboard">
                <div class="painel-topo">
                    <h3>Faturamento por mês ({{ now()->year }})</h3>
                </div>

                <div class="grafico-box">
                    <canvas id="graficoVendasMes"></canvas>
                </div>
            </div>

            <div class="painel-dashboard">
                <div class="painel-topo">
                    <h3>Top clientes</h3>
                </div>

                <div class="lista-dashboard">
                    @forelse($topClientes as $cliente)
                        <div class="linha-lista-dashboard">
                            <div>
                                <strong>{{ $cliente->nome }}</strong>
                                <small>{{ $cliente->total_vendas }} venda(s)</small>
                            </div>
                            <span class="tag-dashboard">
                                {{ moeda($cliente->total_gasto) }}
                            </span>
                        </div>
                    @empty
                        <div class="sem-registros-box">
                            Nenhum cliente com compras registradas ainda.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="dashboard-grid-2">
            <div class="painel-dashboard">
                <div class="painel-topo">
                    <h3>Últimas vendas</h3>
                    <a href="/vendas" class="painel-link">Ver vendas</a>
                </div>

                <div class="table-container">
                    <table class="tabela1">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Data</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ultimasVendas as $venda)
                                <tr>
                                    <td>#{{ $venda->id }}</td>
                                    <td>{{ $venda->cliente->nome ?? 'Cliente removido' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($venda->data_venda)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="{{ statusClasse($venda->status) }}">
                                            {{ $venda->status }}
                                        </span>
                                    </td>
                                    <td>{{ moeda($venda->valor_total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="sem-registros">Nenhuma venda cadastrada ainda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="painel-dashboard">
                <div class="painel-topo">
                    <h3>Produtos mais vendidos</h3>
                    <a href="/produtos" class="painel-link">Ver produtos</a>
                </div>

                <div class="lista-dashboard">
                    @forelse($produtosMaisVendidos as $produto)
                        <div class="linha-lista-dashboard">
                            <div>
                                <strong>{{ $produto->nome }}</strong>
                                <small>Estoque atual: {{ $produto->estoque }}</small>
                            </div>
                            <span class="tag-dashboard">
                                {{ $produto->total_vendido }} vendidos
                            </span>
                        </div>
                    @empty
                        <div class="sem-registros-box">
                            Ainda não há vendas registradas para gerar ranking.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="dashboard-grid-2">
            <div class="painel-dashboard">
                <div class="painel-topo">
                    <h3>Alertas de estoque</h3>
                    <a href="/produtos" class="painel-link">Gerenciar estoque</a>
                </div>

                <div class="lista-dashboard">
                    @forelse($alertasEstoque as $produto)
                        <div class="linha-lista-dashboard">
                            <div>
                                <strong>{{ $produto->nome }}</strong>
                                <small>
                                    @if($produto->estoque <= 0)
                                        Sem estoque
                                    @else
                                        Estoque baixo
                                    @endif
                                </small>
                            </div>

                            @if($produto->estoque <= 0)
                                <span class="tag-dashboard tag-danger">{{ $produto->estoque }}</span>
                            @else
                                <span class="tag-dashboard tag-warning">{{ $produto->estoque }}</span>
                            @endif
                        </div>
                    @empty
                        <div class="sem-registros-box">
                            Nenhum alerta de estoque no momento.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="painel-dashboard">
                <div class="painel-topo">
                    <h3>Ações rápidas</h3>
                </div>

                <div class="acoes-rapidas">
                    <a href="/clientes/novo" class="acao-rapida-card">
                        <strong>Novo cliente</strong>
                        <span>Cadastrar cliente no sistema</span>
                    </a>

                    <a href="{{ route('produtos.create') }}" class="acao-rapida-card">
                        <strong>Novo produto</strong>
                        <span>Adicionar produto ao estoque</span>
                    </a>

                    <a href="/vendas" class="acao-rapida-card">
                        <strong>Nova venda</strong>
                        <span>Registrar uma venda agora</span>
                    </a>

                    <a href="/clientes" class="acao-rapida-card">
                        <strong>Ver clientes</strong>
                        <span>Consultar cadastros e histórico</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <script>
        const labelsMeses = @json($meses);
        const dadosMeses = @json($valoresMes);

        const ctx = document.getElementById('graficoVendasMes');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelsMeses,
                datasets: [{
                    label: 'Faturamento',
                    data: dadosMeses,
                    backgroundColor: '#615bbc',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const valor = Number(context.raw || 0).toLocaleString('pt-BR', {
                                    style: 'currency',
                                    currency: 'BRL'
                                });
                                return ' ' + valor;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return Number(value).toLocaleString('pt-BR', {
                                    style: 'currency',
                                    currency: 'BRL'
                                });
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>
