<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="titulo1">
        <h1>Novo Cliente</h1>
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

        <form class="form-card" action="/clientes" method="POST">
            @csrf

            {{-- DADOS PESSOAIS --}}
            <h2>Dados Pessoais</h2>

            <div class="campo-form">
                <label>Tipo de Pessoa:</label>
                <div style="display: flex; gap: 20px; margin-top: 4px;">
                    <label style="font-weight: normal; display: flex; align-items: center; gap: 6px;">
                        <input type="radio" name="tipo_pessoa" value="F"
                            {{ old('tipo_pessoa', 'F') == 'F' ? 'checked' : '' }}>
                        Pessoa Física
                    </label>
                    <label style="font-weight: normal; display: flex; align-items: center; gap: 6px;">
                        <input type="radio" name="tipo_pessoa" value="J"
                            {{ old('tipo_pessoa') == 'J' ? 'checked' : '' }}>
                        Pessoa Jurídica
                    </label>
                </div>
            </div>

            <div class="campo-form">
                <label for="nome">Nome / Razão Social:</label>
                <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required>
            </div>

            <div class="campo-form">
                <label for="cpf_cnpj">CPF / CNPJ:</label>
                <input type="text" id="cpf_cnpj" name="cpf_cnpj" value="{{ old('cpf_cnpj') }}"
                    placeholder="000.000.000-00 ou 00.000.000/0000-00" maxlength="18">
            </div>

            {{-- CONTATO --}}
            <h2 style="margin-top: 24px;">Contato</h2>

            <div class="campo-form">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="telefone">Telefone Principal:</label>
                    <input type="text" id="telefone" name="telefone" value="{{ old('telefone') }}"
                        placeholder="(00) 00000-0000">
                </div>
                <div class="campo-form">
                    <label for="telefone2">Telefone Secundário:</label>
                    <input type="text" id="telefone2" name="telefone2" value="{{ old('telefone2') }}"
                        placeholder="(00) 00000-0000">
                </div>
            </div>

            {{-- ENDEREÇO --}}
            <h2 style="margin-top: 24px;">Endereço</h2>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="cep">CEP:</label>
                    <input type="text" id="cep" name="cep" value="{{ old('cep') }}"
                        placeholder="00000-000" maxlength="9">
                </div>
                <div class="campo-form">
                    <label for="estado">Estado (UF):</label>
                    <input type="text" id="estado" name="estado" value="{{ old('estado') }}"
                        placeholder="MG" maxlength="2" style="text-transform: uppercase;">
                </div>
            </div>

            <div class="campo-form">
                <label for="logradouro">Logradouro:</label>
                <input type="text" id="logradouro" name="logradouro" value="{{ old('logradouro') }}"
                    placeholder="Rua, Avenida, Travessa...">
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="numero">Número:</label>
                    <input type="text" id="numero" name="numero" value="{{ old('numero') }}"
                        placeholder="Ex: 123 ou S/N">
                </div>
                <div class="campo-form">
                    <label for="complemento">Complemento:</label>
                    <input type="text" id="complemento" name="complemento" value="{{ old('complemento') }}"
                        placeholder="Apto, Bloco, Sala...">
                </div>
            </div>

            <div class="campo-grid">
                <div class="campo-form">
                    <label for="bairro">Bairro:</label>
                    <input type="text" id="bairro" name="bairro" value="{{ old('bairro') }}">
                </div>
                <div class="campo-form">
                    <label for="cidade">Cidade:</label>
                    <input type="text" id="cidade" name="cidade" value="{{ old('cidade') }}">
                </div>
            </div>

            {{-- OBSERVAÇÕES --}}
            <h2 style="margin-top: 24px;">Observações</h2>

            <div class="campo-form">
                <label for="observacao">Observação:</label>
                <textarea id="observacao" name="observacao">{{ old('observacao') }}</textarea>
            </div>

            <div class="form-actions">
                <a href="/clientes" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Salvar Cliente</button>
            </div>
        </form>

    </div>
</body>
</html>
