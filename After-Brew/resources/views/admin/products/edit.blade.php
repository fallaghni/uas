@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-3">Edit Produk Biji Kopi</h3>
<div class="admin-card p-4 col-md-8">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Biji Kopi</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ $product->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Roast Level</label>
                <select name="roast_level" class="form-select">
                    @foreach(['Light Roast', 'Medium Roast', 'Medium-Dark', 'Dark Roast'] as $rl)
                        <option value="{{ $rl }}" {{ $product->roast_level == $rl ? 'selected' : '' }}>{{ $rl }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Berat (gram)</label>
                <input type="number" name="weight_gram" class="form-control" value="{{ $product->weight_gram }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Stok (pcs)</label>
                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Ganti Foto Produk (Opsional)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="2">{{ $product->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-coffee">Update Produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection