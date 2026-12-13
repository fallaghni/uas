<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>After Brew - Toko Biji Kopi Pilihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="{{ route('store.index') }}">
            <i class="bi bi-cup-hot-fill"></i> After Brew
        </a>
        <div class="d-flex align-items-center gap-3">
            @auth
                <a href="{{ route('cart.index') }}" class="btn btn-outline-warning btn-sm position-relative">
                    <i class="bi bi-cart3"></i> Keranjang
                    <span class="badge bg-danger ms-1">{{ count(session('cart', [])) }}</span>
                </a>
                <a href="{{ route('user.orders') }}" class="text-white text-decoration-none small">Pesanan Saya</a>
                <a href="{{ route('profile.edit') }}" class="text-white text-decoration-none small">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                <a href="{{ route('register') }}" class="btn btn-warning btn-sm fw-bold">Register</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>