<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

<body>
    <div class="titulo1">
        <h1>MINHA EMPRESA</h1>
    </div>

    <div class="login-page">
        <div class="login-card">
            <div class="login-header">
                <h2>Acessar sistema</h2>
                <p>Entre com seu e-mail e senha</p>
            </div>

            @if (session('status'))
                <div class="mensagem-sucesso">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mensagem-erro">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                <div class="campo-form">
                    <label for="email">E-mail</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Digite seu e-mail"
                    >
                </div>

                <div class="campo-form">
                    <label for="password">Senha</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Digite sua senha"
                    >
                </div>

                <div class="login-options">
                    <label class="login-remember">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>Lembrar de mim</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="login-link">
                            Esqueceu a senha?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-salvar btn-login">
                    Entrar
                </button>
            </form>

            <div class="login-footer">
                <span>Usuário de teste:</span>
                <strong>admin@admin.com</strong>
            </div>
        </div>
    </div>
</body>

</html>
