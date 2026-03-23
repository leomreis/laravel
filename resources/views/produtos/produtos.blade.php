<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="titulo1">
        <h1>Produtos</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'produtos'])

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
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produtos as $produto)
                    <tr>
                        <td>{{ $produto->id }}</td>
                        <td>{{ $produto->nome }}</td>
                        <td>{{ $produto->descricao ?? '—' }}</td>
                        <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                        <td>
                            <span style="
                                background: {{ $produto->estoque > 0 ? '#d4f4e2' : '#fde8e8' }};
                                color: {{ $produto->estoque > 0 ? '#1a6b3c' : '#8b1f1f' }};
                                padding: 2px 10px; border-radius: 10px;
                                font-size: 12px; font-weight: 600;">
                                {{ $produto->estoque }}
                            </span>
                        </td>
                        <td>
                            <div class="acoes">
                                <a href="{{ route('produtos.edit', $produto->id) }}" class="btn-editar">
                                    Editar
                                </a>
                                <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-excluir"
                                        onclick="return confirm('Excluir este produto?')">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="toolbar">
            <a href="{{ route('produtos.create') }}" class="btn-novo">+ Novo Produto</a>
        </div>

    </div>
</body>
</html>
