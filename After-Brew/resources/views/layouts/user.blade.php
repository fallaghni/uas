<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>After Brew</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/afterbrew.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark navbar-afterbrew sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('store.index') }}">
            <i class="bi bi-cup-hot-fill"></i> After Brew
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarUser">
            <ul class="navbar-nav me-auto ms-lg-3 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('store.index') ? 'active' : '' }}" href="{{ route('store.index') }}">
                        Katalog Kopi
                    </a>
                </li>
                @auth
                    @if(Auth::user()->role === 'user')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.orders') ? 'active' : '' }}" href="{{ route('user.orders') }}">
                            Pesanan Saya
                        </a>
                    </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.products.index') }}" class="btn btn-coffee btn-sm px-3">Panel Admin</a>
                    @else
                        <a href="{{ route('cart.index') }}" class="btn btn-coffee btn-sm px-3">
                            <i class="bi bi-cart3 me-1"></i> Keranjang ({{ count(session('cart', [])) }})
                        </a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-danger btn-sm px-3">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-coffee btn-sm px-3">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer-afterbrew py-3 mt-5">
    <div class="container text-center small">
        &copy; {{ date('Y') }} After Brew
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>