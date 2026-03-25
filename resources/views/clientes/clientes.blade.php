<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

<body>
    <div class="titulo1">
        <h1>Meus Clientes</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'clientes'])

    <div class="page-container">

        @if (session('success'))
            <div class="mensagem-sucesso">{{ session('success') }}</div>
        @endif

        <div class="dashboard-grid-cards dashboard-grid-cards-sec">
            <div class="dash-card mini">
                <span class="dash-label">Total cadastrado</span>
                <strong class="dash-value">{{ $totalClientes }}</strong>
            </div>

            <div class="dash-card mini">
                <span class="dash-label">Resultados encontrados</span>
                <strong class="dash-value">{{ $totalFiltrado }}</strong>
            </div>

            <div class="dash-card mini">
                <span class="dash-label">Pessoa física</span>
                <strong class="dash-value">{{ $clientesFisicos }}</strong>
            </div>

            <div class="dash-card mini">
                <span class="dash-label">Pessoa jurídica</span>
                <strong class="dash-value">{{ $clientesJuridicos }}</strong>
            </div>
        </div>

        <div class="form-card" style="margin-bottom: 20px;">
            <form method="GET" action="/clientes">
                <div class="filtros-grid">
                    <div class="campo-form">
                        <label for="busca">Pesquisar</label>
                        <input type="text" id="busca" name="busca" value="{{ request('busca') }}"
                            placeholder="Nome, e-mail, CPF/CNPJ ou telefone">
                    </div>

                    <div class="campo-form">
                        <label for="tipo">Tipo</label>
                        <select id="tipo" name="tipo">
                            <option value="">Todos</option>
                            <option value="F" {{ request('tipo') == 'F' ? 'selected' : '' }}>Pessoa Física</option>
                            <option value="J" {{ request('tipo') == 'J' ? 'selected' : '' }}>Pessoa Jurídica
                            </option>
                        </select>
                    </div>

                    <div class="campo-form">
                        <label for="cidade">Cidade</label>
                        <select id="cidade" name="cidade">
                            <option value="">Todas</option>
                            @foreach ($cidades as $itemCidade)
                                <option value="{{ $itemCidade }}"
                                    {{ request('cidade') == $itemCidade ? 'selected' : '' }}>
                                    {{ $itemCidade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="campo-form">
                        <label for="ordenar">Ordenar por</label>
                        <select id="ordenar" name="ordenar">
                            <option value="recentes"
                                {{ request('ordenar', 'recentes') == 'recentes' ? 'selected' : '' }}>Mais recentes
                            </option>
                            <option value="antigos" {{ request('ordenar') == 'antigos' ? 'selected' : '' }}>Mais
                                antigos</option>
                            <option value="nome_asc" {{ request('ordenar') == 'nome_asc' ? 'selected' : '' }}>Nome A-Z
                            </option>
                            <option value="nome_desc" {{ request('ordenar') == 'nome_desc' ? 'selected' : '' }}>Nome
                                Z-A</option>
                            <option value="mais_vendas" {{ request('ordenar') == 'mais_vendas' ? 'selected' : '' }}>
                                Mais compras</option>
                        </select>
                    </div>
                </div>

                <div class="toolbar toolbar-between">
                    <div class="acoes">
                        <button type="submit" class="btn-salvar">Aplicar filtros</button>
                        <a href="/clientes" class="btn-cancelar">Limpar</a>
                    </div>

                    <a href="/clientes/novo" class="btn-novo">+ Novo Cliente</a>
                </div>
            </form>
        </div>

        <div class="table-container">
            <table class="tabela1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>CPF / CNPJ</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Cidade / UF</th>
                        <th>Compras</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                        @php
                            $bgTipo = $cliente->tipo_pessoa == 'F' ? '#e8e7fd' : '#d4f4e2';
                            $corTipo = $cliente->tipo_pessoa == 'F' ? '#3d3789' : '#1a6b3c';
                            $textoTipo = $cliente->tipo_pessoa == 'F' ? 'Física' : 'Jurídica';
                        @endphp

                        <tr>
                            <td>{{ $cliente->id }}</td>
                            <td>{{ $cliente->nome }}</td>
                            <td>
                                <span
                                    style="background: {{ $bgTipo }}; color: {{ $corTipo }};
                                 padding: 2px 10px; border-radius: 10px; font-size: 12px; font-weight: 600;">
                                    {{ $textoTipo }}
                                </span>
                            </td>
                            <td>{{ $cliente->cpf_cnpj ?: '—' }}</td>
                            <td>{{ $cliente->email }}</td>
                            <td>{{ $cliente->telefone ?: ($cliente->telefone2 ?: '—') }}</td>
                            <td>
                                @if ($cliente->cidade)
                                    {{ $cliente->cidade }}{{ $cliente->estado ? ' / ' . strtoupper($cliente->estado) : '' }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $cliente->vendas_count }}</td>
                            <td>
                                <div class="acoes">
                                    <a href="/clientes/{{ $cliente->id }}" class="btn-salvar btn-sm">
                                        Perfil
                                    </a>

                                    <a href="/clientes/{{ $cliente->id }}/editar" class="btn-editar btn-sm">
                                        Editar
                                    </a>

                                    <form action="/clientes/{{ $cliente->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-excluir btn-sm"
                                            onclick="return confirm('Excluir este cliente?')">
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="sem-registros">
                                Nenhum cliente encontrado com os filtros aplicados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="paginacao-wrap">
            {{ $clientes->links() }}
        </div>

    </div>
</body>

</html>
