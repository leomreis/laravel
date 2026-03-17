<nav class="{{ $pagina == 'clientes' ? 'navClientes' : 'navHome' }}">
    <ul>
        @if($pagina == 'home')
            <li>
                <a href="/clientes">Meus Clientes</a>
            </li>
        @endif

        @if($pagina == 'clientes')
            <li>
                <a href="/">Voltar</a>
            </li>
        @endif
    </ul>
</nav>
