<nav class="navbar navbar-expand-sm navbar-dark bg-dark w-100">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">MyApp</a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link text-light" href="/">Products</a>
            </li>

            @guest
                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ route('register') }}">Sign Up</a>
                </li>
            @endguest

            @auth
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm ms-2">Logout</button>
                    </form>
                </li>
            @endauth
        </ul>
    </div>
</nav>
