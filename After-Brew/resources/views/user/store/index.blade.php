@extends('layouts.user')

@section('content')
<!-- Hero Banner Ringkas (Gradasi Cokelat & Hitam) -->
<div class="hero-roastery p-4 mb-4 text-white">
    <div class="mb-3">
        <h2 class="fw-bold mb-1">Katalog Biji Kopi</h2>
        <p class="text-light opacity-75 small mb-0">Pilih biji kopi sangrai segar Nusantara.</p>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-2 p-md-3 rounded-3 shadow-sm">
        <form action="{{ route('store.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama kopi..." value="{{ $search ?? '' }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-espresso w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                @if(!empty($search) || !empty($categoryId))
                    <a href="{{ route('store.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Grid Katalog Produk -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Daftar Biji Kopi</h5>
    <span class="badge bg-white text-dark border px-3 py-2">{{ $products->count() }} Produk</span>
</div>

<div class="row g-4">
    @forelse($products as $product)
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card product-card h-100">
            <div class="product-img-wrap position-relative">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                <span class="badge badge-roast rounded-pill position-absolute top-0 end-0 m-2 shadow-sm">
                    {{ $product->roast_level }}
                </span>
            </div>

            <div class="card-body d-flex flex-column p-3">
                <div class="mb-2">
                    <span class="badge badge-category rounded-pill">{{ $product->category->name }}</span>
                </div>
                <h5 class="fw-bold mb-2">{{ $product->name }}</h5>

                <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                    <span><i class="bi bi-box-seam me-1"></i>{{ $product->weight_gram }}g</span>
                    <span class="badge {{ $product->stock > 5 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }}">
                        Stok: {{ $product->stock }}
                    </span>
                </div>

                <div class="mt-auto pt-3 border-top">
                    <div class="fs-5 fw-bold text-dark mb-2">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    @if($product->stock > 0)
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control form-control-sm text-center fw-semibold" style="width: 64px;">
                            <button type="submit" class="btn btn-coffee btn-sm w-100">
                                <i class="bi bi-cart-plus me-1"></i> Keranjang
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary btn-sm w-100" disabled>Stok Habis</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="admin-card p-5 text-center">
            <i class="bi bi-cup-hot fs-1 text-muted mb-2 d-block"></i>
            <h5 class="fw-bold">Biji Kopi Tidak Ditemukan</h5>
            <p class="text-muted mb-0">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection