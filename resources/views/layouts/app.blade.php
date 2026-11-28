<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'BookSpace')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            BookSpace
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Início
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('livros.index') }}">
                        Livros
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('categorias.index') }}">
                        Categorias
                    </a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('favoritos.index') }}">
                            ♥ Os meus favoritos
                        </a>
                    </li>
                @endauth
            </ul>

            <ul class="navbar-nav">

                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-primary ms-lg-2"
                           href="{{ route('register') }}">
                            Registar
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <span class="nav-link">
                            Olá, {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button class="btn btn-outline-light btn-sm mt-1">
                                Logout
                            </button>
                        </form>
                    </li>
                @endguest

            </ul>

        </div>
    </div>
</nav>

<main class="container py-4">

    @yield('content')

</main>

<footer class="bg-dark text-white text-center py-3 mt-5">

    <p class="mb-2">
        &copy; {{ date('Y') }} BookSpace - Biblioteca Online
    </p>

    <a href="{{ route('contactos') }}"
       class="text-white text-decoration-none">
        Contactos
    </a>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
