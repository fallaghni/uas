@extends('layouts.user')

@section('content')
<div class="p-4 mb-4 bg-dark text-white rounded-3">
    <h2 class="fw-bold">Katalog Biji After Brew</h2>
    <p class="mb-3 text-light">Pilih biji kopi segar langsung dari roastery terbaik.</p>
    <form action="{{ route('store.index') }}" method="GET" class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Cari kopi (misal: Gayo, Kintamani)..." value="{{ $search ?? '' }}">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-warning w-100 fw-bold">Cari Biji Kopi</button>
        </div>
    </form>
</div>

<div class="row g-4">
    @foreach($products as $product)
    <div class="col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top object-fit-cover" style="height: 200px;">
            <div class="card-body d-flex flex-column">
                <span class="badge bg-secondary align-self-start mb-1">{{ $product->category->name }}</span>
                <h5 class="card-title fw-bold mb-1">{{ $product->name }}</h5>
                <small class="text-muted mb-2">{{ $product->roast_level }} • {{ $product->weight_gram }}g</small>
                <p class="fw-bold text-success fs-5 mt-auto mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <small class="text-muted mb-3">Stok: <strong>{{ $product->stock }}</strong></small>

                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control form-control-sm" style="width: 65px;">
                        <button type="submit" class="btn btn-dark btn-sm w-100">+ Keranjang</button>
                    </form>
                @else
                    <button class="btn btn-secondary btn-sm w-100" disabled>Stok Habis</button>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection