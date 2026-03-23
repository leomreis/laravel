<nav class="navHome">
    <ul>
        @if($pagina != 'home')
            <li><a href="javascript:history.back()">Voltar</a></li>
        @endif

        @if($pagina != 'home')
            <li><a href="/">Home</a></li>
        @endif

        @if($pagina != 'clientes')
            <li><a href="/clientes">Meus Clientes</a></li>
        @endif

        @if($pagina != 'vendas')
            <li><a href="/vendas">Vendas</a></li>
        @endif

        @if($pagina != 'produtos')
            <li><a href="/produtos">Produtos</a></li>
        @endif


    </ul>
</nav>
