<header>
    @if (Route::has('login'))
        <nav>
            @auth
                <a href="{{ url('/dashboard') }}">
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            @else
                <a href="{{ url('/') }}">
                    Inicio
                </a>
                <a href="{{ route('login') }}">
                    Log in
                </a>
                <a href="{{ route('register') }}">
                    Register
                </a>
            @endauth
        </nav>
    @endif
</header>