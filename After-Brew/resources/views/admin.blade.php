<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - After Brew</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex">
    <!-- Sidebar Admin -->
    <div class="bg-dark text-white p-3 vh-100 position-sticky top-0" style="width: 250px;">
        <h4 class="fw-bold mb-4"><i class="bi bi-cup-hot-fill text-warning"></i> Admin Kopi</h4>
        <ul class="nav nav-pills flex-column gap-2">
            <li class="nav-item">
                <a href="{{ route('admin.products.index') }}" class="nav-link text-white {{ request()->routeIs('admin.products.*') ? 'active bg-warning text-dark fw-bold' : '' }}">
                    <i class="bi bi-box-seam me-2"></i> Produk Biji Kopi
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.categories.index') }}" class="nav-link text-white {{ request()->routeIs('admin.categories.*') ? 'active bg-warning text-dark fw-bold' : '' }}">
                    <i class="bi bi-tags me-2"></i> Kategori
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.suppliers.index') }}" class="nav-link text-white {{ request()->routeIs('admin.suppliers.*') ? 'active bg-warning text-dark fw-bold' : '' }}">
                    <i class="bi bi-truck me-2"></i> Supplier
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.orders.index') }}" class="nav-link text-white {{ request()->routeIs('admin.orders.*') ? 'active bg-warning text-dark fw-bold' : '' }}">
                    <i class="bi bi-receipt me-2"></i> Daftar Penjualan
                </a>
            </li>
        </ul>
        <hr>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger w-100 btn-sm">Logout ({{ Auth::user()->name }})</button>
        </form>
    </div>

    <!-- Konten Utama Admin -->
    <div class="flex-grow-1 p-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>