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

        @if(session('success'))
            <div class="mensagem-sucesso">{{ session('success') }}</div>
        @endif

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
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientes as $cliente)
                        @php
                            $bgTipo = $cliente->tipo_pessoa == 'F' ? '#e8e7fd' : '#d4f4e2';
                            $corTipo = $cliente->tipo_pessoa == 'F' ? '#3d3789' : '#1a6b3c';
                            $textoTipo = $cliente->tipo_pessoa == 'F' ? 'Física' : 'Jurídica';
                        @endphp

                        <tr>
                            <td>{{ $cliente->id }}</td>
                            <td>{{ $cliente->nome }}</td>
                            <td>
                                <span style="background: {{ $bgTipo }}; color: {{ $corTipo }}; padding: 2px 8px; border-radius: 10px; font-size: 12px; font-weight: 600;">
                                    {{ $textoTipo }}
                                </span>
                            </td>
                            <td>{{ $cliente->cpf_cnpj ?? '—' }}</td>
                            <td>{{ $cliente->email }}</td>
                            <td>{{ $cliente->telefone ?? '—' }}</td>
                            <td>
                                @if($cliente->cidade)
                                    {{ $cliente->cidade }}{{ $cliente->estado ? ' / ' . strtoupper($cliente->estado) : '' }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <div class="acoes">
                                    <a href="/clientes/{{ $cliente->id }}" class="btn-salvar" style="padding: 6px 12px; font-size: 13px;">
                                        Ver Perfil
                                    </a>
                                    <a href="/clientes/{{ $cliente->id }}/editar" class="btn-editar">
                                        Editar
                                    </a>
                                    <form action="/clientes/{{ $cliente->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-excluir" onclick="return confirm('Excluir este cliente?')">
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

        <div class="toolbar">
            <a href="/clientes/novo" class="btn-novo">+ Novo Cliente</a>
        </div>

    </div>
</body>

</html>
