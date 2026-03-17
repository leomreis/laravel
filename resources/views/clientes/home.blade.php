<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAGINA INICIAL</title>
    <link rel="stylesheet" href=" {{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="titulo1">
        <h1>CONTROLE DE CLIENTES</h1>
    </div>
    @include('partials.navbar', ['pagina' => 'home'])
</body>
</html>
