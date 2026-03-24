<nav class="navHome">
    <ul>
        @if($pagina != 'home')
            <li><a href="{{ route('home') }}">Home</a></li>
        @endif

        @if($pagina != 'clientes')
            <li><a href="/clientes">Clientes</a></li>
        @endif

        @if($pagina != 'vendas')
            <li><a href="/vendas">Vendas</a></li>
        @endif

        @if($pagina != 'produtos')
            <li><a href="/produtos">Produtos</a></li>
        @endif

        @auth
            <li class="nav-user-area">
                <span class="nav-user-name">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-cancelar nav-logout-btn">
                        Sair
                    </button>
                </form>
            </li>
        @endauth
    </ul>
</nav>
