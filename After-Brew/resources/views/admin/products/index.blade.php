@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Data Produk Biji Kopi</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-coffee">+ Tambah Produk</a>
</div>

<form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari nama biji kopi..." value="{{ $search ?? '' }}">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-espresso w-100">Cari</button>
    </div>
</form>

<div class="admin-card overflow-hidden">
    <table class="table table-coffee table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Kopi</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
            <tr>
                <td><img src="{{ asset('storage/' . $p->image) }}" width="55" height="55" class="rounded object-fit-cover"></td>
                <td class="fw-bold">{{ $p->name }} <br><small class="text-muted fw-normal">{{ $p->roast_level }} ({{ $p->weight_gram }}g)</small></td>
                <td>{{ $p->category->name }}</td>
                <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                <td><span class="badge {{ $p->stock <= 5 ? 'bg-danger' : 'bg-success' }}">{{ $p->stock }} pcs</span></td>
                <td>
                    <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada produk biji kopi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection