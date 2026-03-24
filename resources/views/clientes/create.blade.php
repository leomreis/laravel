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

            <div class="form-topo-cliente">
                <div>
                    <h2>Cadastrar Novo Cliente</h2>
                    <p>Preencha os dados principais, contatos e endereço do cliente.</p>
                </div>
            </div>

            <div class="bloco-formulario">
                <h3 class="subtitulo-formulario">Dados principais</h3>

                <div class="campo-grid">
                    <div class="campo-form">
                        <label for="nome">Nome completo / Razão social</label>
                        <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required>
                    </div>

                    <div class="campo-form">
                        <label for="tipo_pessoa">Tipo de pessoa</label>
                        <select id="tipo_pessoa" name="tipo_pessoa" required>
                            <option value="F" {{ old('tipo_pessoa', 'F') == 'F' ? 'selected' : '' }}>Pessoa Física</option>
                            <option value="J" {{ old('tipo_pessoa') == 'J' ? 'selected' : '' }}>Pessoa Jurídica</option>
                        </select>
                    </div>
                </div>

                <div class="campo-grid">
                    <div class="campo-form">
                        <label for="cpf_cnpj">CPF / CNPJ</label>
                        <input type="text" id="cpf_cnpj" name="cpf_cnpj" value="{{ old('cpf_cnpj') }}" placeholder="Digite o CPF ou CNPJ">
                    </div>

                    <div class="campo-form">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="cliente@email.com">
                    </div>
                </div>
            </div>

            <div class="bloco-formulario">
                <h3 class="subtitulo-formulario">Contatos</h3>

                <div class="campo-grid">
                    <div class="campo-form">
                        <label for="telefone">Telefone principal</label>
                        <input type="text" id="telefone" name="telefone" value="{{ old('telefone') }}" placeholder="(00) 00000-0000">
                    </div>

                    <div class="campo-form">
                        <label for="telefone2">Telefone secundário</label>
                        <input type="text" id="telefone2" name="telefone2" value="{{ old('telefone2') }}" placeholder="(00) 00000-0000">
                    </div>
                </div>
            </div>

            <div class="bloco-formulario">
                <h3 class="subtitulo-formulario">Endereço</h3>

                <div class="campo-grid campo-grid-3">
                    <div class="campo-form">
                        <label for="cep">CEP</label>
                        <input type="text" id="cep" name="cep" value="{{ old('cep') }}" placeholder="00000-000">
                    </div>

                    <div class="campo-form grid-span-2">
                        <label for="logradouro">Logradouro</label>
                        <input type="text" id="logradouro" name="logradouro" value="{{ old('logradouro') }}" placeholder="Rua, avenida, etc.">
                    </div>
                </div>

                <div class="campo-grid campo-grid-3">
                    <div class="campo-form">
                        <label for="numero">Número</label>
                        <input type="text" id="numero" name="numero" value="{{ old('numero') }}" placeholder="Nº">
                    </div>

                    <div class="campo-form grid-span-2">
                        <label for="complemento">Complemento</label>
                        <input type="text" id="complemento" name="complemento" value="{{ old('complemento') }}" placeholder="Casa, apto, sala...">
                    </div>
                </div>

                <div class="campo-grid">
                    <div class="campo-form">
                        <label for="bairro">Bairro</label>
                        <input type="text" id="bairro" name="bairro" value="{{ old('bairro') }}">
                    </div>

                    <div class="campo-form">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade" value="{{ old('cidade') }}">
                    </div>
                </div>

                <div class="campo-grid">
                    <div class="campo-form">
                        <label for="estado">UF</label>
                        <input type="text" id="estado" name="estado" maxlength="2" value="{{ old('estado') }}" placeholder="SP">
                    </div>
                </div>
            </div>

            <div class="bloco-formulario">
                <h3 class="subtitulo-formulario">Observações</h3>

                <div class="campo-form">
                    <label for="observacao">Informações adicionais</label>
                    <textarea id="observacao" name="observacao" rows="4" placeholder="Anotações importantes sobre o cliente">{{ old('observacao') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <a href="/clientes" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Salvar Cliente</button>
            </div>
        </form>

    </div>

    <script>
        function aplicarMascara(elemento, fnMascara) {
            elemento.addEventListener('input', function() {
                this.value = fnMascara(this.value);
            });
        }

        function somenteNumeros(valor) {
            return valor.replace(/\D/g, '');
        }

        function mascaraTelefone(valor) {
            valor = somenteNumeros(valor).slice(0, 11);

            if (valor.length <= 10) {
                return valor
                    .replace(/^(\d{2})(\d)/g, '($1) $2')
                    .replace(/(\d{4})(\d)/, '$1-$2');
            }

            return valor
                .replace(/^(\d{2})(\d)/g, '($1) $2')
                .replace(/(\d{5})(\d)/, '$1-$2');
        }

        function mascaraCep(valor) {
            valor = somenteNumeros(valor).slice(0, 8);
            return valor.replace(/(\d{5})(\d)/, '$1-$2');
        }

        function mascaraCpfCnpj(valor) {
            valor = somenteNumeros(valor);

            if (valor.length <= 11) {
                valor = valor.slice(0, 11);
                return valor
                    .replace(/(\d{3})(\d)/, '$1.$2')
                    .replace(/(\d{3})(\d)/, '$1.$2')
                    .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            }

            valor = valor.slice(0, 14);
            return valor
                .replace(/^(\d{2})(\d)/, '$1.$2')
                .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
                .replace(/\.(\d{3})(\d)/, '.$1/$2')
                .replace(/(\d{4})(\d)/, '$1-$2');
        }

        aplicarMascara(document.getElementById('telefone'), mascaraTelefone);
        aplicarMascara(document.getElementById('telefone2'), mascaraTelefone);
        aplicarMascara(document.getElementById('cep'), mascaraCep);
        aplicarMascara(document.getElementById('cpf_cnpj'), mascaraCpfCnpj);

        document.getElementById('estado').addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z]/g, '').toUpperCase().slice(0, 2);
        });
    </script>
</body>

</html>
