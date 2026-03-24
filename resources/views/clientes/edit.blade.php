<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="titulo1">
        <h1>Editar Cliente</h1>
    </div>

    @include('partials.navbar', ['pagina' => 'clientes'])

    <div class="page-container-sm">

        @if($errors->any())
            <div class="mensagem-erro">
                <ul>
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="form-card" action="/clientes/{{ $cliente->id }}" method="POST">
            @csrf
            @method('PUT')

            <h2>Editando: {{ $cliente->nome }}</h2>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome', $cliente->nome) }}" required>
                </div>

                <div class="campo-form">
                    <label for="tipo_pessoa">Tipo de pessoa</label>
                    <select id="tipo_pessoa" name="tipo_pessoa" required>
                        <option value="F" {{ old('tipo_pessoa', $cliente->tipo_pessoa) == 'F' ? 'selected' : '' }}>Pessoa Física</option>
                        <option value="J" {{ old('tipo_pessoa', $cliente->tipo_pessoa) == 'J' ? 'selected' : '' }}>Pessoa Jurídica</option>
                    </select>
                </div>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="cpf_cnpj">CPF / CNPJ</label>
                    <input type="text" id="cpf_cnpj" name="cpf_cnpj" value="{{ old('cpf_cnpj', $cliente->cpf_cnpj) }}">
                </div>

                <div class="campo-form">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $cliente->email) }}" required>
                </div>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="telefone">Telefone principal</label>
                    <input type="text" id="telefone" name="telefone" value="{{ old('telefone', $cliente->telefone) }}">
                </div>

                <div class="campo-form">
                    <label for="telefone2">Telefone secundário</label>
                    <input type="text" id="telefone2" name="telefone2" value="{{ old('telefone2', $cliente->telefone2) }}">
                </div>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="cep">CEP</label>
                    <input type="text" id="cep" name="cep" value="{{ old('cep', $cliente->cep) }}">
                </div>

                <div class="campo-form">
                    <label for="bairro">Bairro</label>
                    <input type="text" id="bairro" name="bairro" value="{{ old('bairro', $cliente->bairro) }}">
                </div>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="logradouro">Logradouro</label>
                    <input type="text" id="logradouro" name="logradouro" value="{{ old('logradouro', $cliente->logradouro) }}">
                </div>

                <div class="campo-form">
                    <label for="numero">Número</label>
                    <input type="text" id="numero" name="numero" value="{{ old('numero', $cliente->numero) }}">
                </div>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="complemento">Complemento</label>
                    <input type="text" id="complemento" name="complemento" value="{{ old('complemento', $cliente->complemento) }}">
                </div>

                <div class="campo-form">
                    <label for="cidade">Cidade</label>
                    <input type="text" id="cidade" name="cidade" value="{{ old('cidade', $cliente->cidade) }}">
                </div>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="estado">UF</label>
                    <input type="text" id="estado" name="estado" maxlength="2" value="{{ old('estado', $cliente->estado) }}">
                </div>
            </div>

            <div class="campo-form">
                <label for="observacao">Observações</label>
                <textarea id="observacao" name="observacao" rows="4">{{ old('observacao', $cliente->observacao) }}</textarea>
            </div>

            <div class="form-actions">
                <a href="/clientes" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Atualizar Cliente</button>
            </div>
        </form>

    </div>
</body>
</html>
