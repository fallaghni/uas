@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-3">Tambah Produk Biji Kopi</h3>
<div class="admin-card p-4 col-md-8">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Biji Kopi</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Roast Level</label>
                <select name="roast_level" class="form-select">
                    <option value="Light Roast">Light Roast</option>
                    <option value="Medium Roast">Medium Roast</option>
                    <option value="Medium-Dark">Medium-Dark</option>
                    <option value="Dark Roast">Dark Roast</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Berat (gram)</label>
                <input type="number" name="weight_gram" class="form-control" value="250" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Stok Awal (pcs)</label>
                <input type="number" name="stock" class="form-control" value="10" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Foto Produk</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-coffee">Simpan Produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection