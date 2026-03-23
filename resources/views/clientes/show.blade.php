<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cliente->nome }}</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="titulo1">
        <h1>Perfil do Cliente</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'clientes'])

    <div class="page-container">

        {{-- CABEÇALHO DO PERFIL --}}
        <div class="form-card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                        <h2 style="font-size: 20px; color: #1f2d3d; font-weight: 700; margin: 0;">
                            {{ $cliente->nome }}
                        </h2>
                        <span style="background: #e8e7fd; color: #3d3789; padding: 2px 10px; border-radius: 10px; font-size: 12px; font-weight: 600;">
                            {{ $cliente->tipo_pessoa == 'F' ? 'Pessoa Física' : 'Pessoa Jurídica' }}
                        </span>
                    </div>
                    @if($cliente->cpf_cnpj)
                        <div style="font-size: 13px; color: #666; margin-bottom: 2px;">
                            {{ $cliente->tipo_pessoa == 'F' ? 'CPF' : 'CNPJ' }}: {{ $cliente->cpf_cnpj }}
                        </div>
                    @endif
                    <div style="font-size: 13px; color: #666;">
                        {{ $cliente->email }}
                    </div>
                </div>
                <div style="display: flex; gap: 8px;">
                    <a href="/clientes/{{ $cliente->id }}/editar" class="btn-editar">Editar</a>
                    <form action="/clientes/{{ $cliente->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-excluir"
                            onclick="return confirm('Excluir este cliente?')">Excluir</button>
                    </form>
                </div>
            </div>

            {{-- CARDS DE RESUMO --}}
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 20px;">
                <div style="background: #f5f4fc; border-radius: 8px; padding: 14px; text-align: center;">
                    <div style="font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                        Total de Vendas
                    </div>
                    <div style="font-size: 24px; font-weight: 700; color: #615bbc;">
                        {{ $totalVendas }}
                    </div>
                </div>
                <div style="background: #f5f4fc; border-radius: 8px; padding: 14px; text-align: center;">
                    <div style="font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                        Total Gasto
                    </div>
                    <div style="font-size: 24px; font-weight: 700; color: #615bbc;">
                        R$ {{ number_format($totalGasto, 2, ',', '.') }}
                    </div>
                </div>
                <div style="background: #f5f4fc; border-radius: 8px; padding: 14px; text-align: center;">
                    <div style="font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
                        Última Compra
                    </div>
                    <div style="font-size: 20px; font-weight: 700; color: #615bbc;">
                        {{ $ultimaVenda ? \Carbon\Carbon::parse($ultimaVenda->data_venda)->format('d/m/Y') : '—' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- DADOS COMPLETOS --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">

            {{-- Contato --}}
            <div class="form-card">
                <h2>Contato</h2>
                <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
                    <tr>
                        <td style="color: #888; padding: 6px 0; width: 140px;">Telefone principal</td>
                        <td style="padding: 6px 0;">{{ $cliente->telefone ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #888; padding: 6px 0;">Telefone secundário</td>
                        <td style="padding: 6px 0;">{{ $cliente->telefone2 ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #888; padding: 6px 0;">E-mail</td>
                        <td style="padding: 6px 0;">{{ $cliente->email }}</td>
                    </tr>
                </table>
            </div>

            {{-- Endereço --}}
            <div class="form-card">
                <h2>Endereço</h2>
                <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
                    <tr>
                        <td style="color: #888; padding: 6px 0; width: 140px;">Logradouro</td>
                        <td style="padding: 6px 0;">
                            {{ $cliente->logradouro ?? '—' }}
                            @if($cliente->numero), {{ $cliente->numero }}@endif
                            @if($cliente->complemento) — {{ $cliente->complemento }}@endif
                        </td>
                    </tr>
                    <tr>
                        <td style="color: #888; padding: 6px 0;">Bairro</td>
                        <td style="padding: 6px 0;">{{ $cliente->bairro ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="color: #888; padding: 6px 0;">Cidade / UF</td>
                        <td style="padding: 6px 0;">
                            {{ $cliente->cidade ?? '—' }}
                            @if($cliente->estado) / {{ strtoupper($cliente->estado) }}@endif
                        </td>
                    </tr>
                    <tr>
                        <td style="color: #888; padding: 6px 0;">CEP</td>
                        <td style="padding: 6px 0;">{{ $cliente->cep ?? '—' }}</td>
                    </tr>
                </table>
            </div>

        </div>

        {{-- OBSERVAÇÃO --}}
        @if($cliente->observacao)
            <div class="form-card" style="margin-bottom: 24px;">
                <h2>Observações</h2>
                <p style="font-size: 14px; color: #444; line-height: 1.6; margin-top: 8px;">
                    {{ $cliente->observacao }}
                </p>
            </div>
        @endif

        {{-- HISTÓRICO DE VENDAS --}}
        <h2 style="font-size: 18px; font-weight: 700; color: #1f2d3d; margin-bottom: 12px;">
            Histórico de Vendas
        </h2>

        @if($cliente->vendas->isEmpty())
            <div class="form-card" style="text-align: center; color: #888; font-size: 14px;">
                Este cliente ainda não possui vendas cadastradas.
            </div>
        @else
            <div class="table-container">
                <table class="tabela1">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Data</th>
                            <th>Produtos</th>
                            <th>Valor Total</th>
                            <th>Status</th>
                            <th>Observação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cliente->vendas->sortByDesc('data_venda') as $venda)
                        <tr>
                            <td>{{ $venda->id }}</td>
                            <td>{{ \Carbon\Carbon::parse($venda->data_venda)->format('d/m/Y') }}</td>
                            <td>
                                @foreach($venda->itens as $item)
                                    <div style="font-size: 13px; line-height: 1.7;">
                                        {{ $item->produto->nome }}
                                        — Qtd: {{ $item->quantidade }}
                                        — R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                                    </div>
                                @endforeach
                            </td>
                            <td><strong>R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</strong></td>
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
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</body>
</html>
