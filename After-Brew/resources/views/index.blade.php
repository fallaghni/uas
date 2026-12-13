@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Data Produk Biji Kopi</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

<!-- Form Search GET -->
<form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari nama biji kopi..." value="{{ $search ?? '' }}">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-dark w-100">Cari</button>
    </div>
</form>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>Gambar</th>
                <th>Nama Kopi</th>
                <th>Kategori & Supplier</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td><img src="{{ asset('storage/' . $p->image) }}" width="55" height="55" class="rounded object-fit-cover"></td>
                <td class="fw-bold">{{ $p->name }} <br><small class="text-muted">{{ $p->roast_level }} ({{ $p->weight_gram }}g)</small></td>
                <td>{{ $p->category->name }} <br><small class="text-muted">{{ $p->supplier->name }}</small></td>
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
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
@extends('layouts.admin')

@section('content')
<h3 class="fw-bold mb-3">Daftar Transaksi Penjualan</h3>
<div class="card shadow-sm">
    <table class="table table-bordered align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>No. Invoice</th>
                <th>Tanggal</th>
                <th>Pembeli & Alamat</th>
                <th>Item Biji Kopi</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td class="fw-bold text-primary">{{ $order->invoice_number }}</td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                <td>{{ $order->user->name }}<br><small class="text-muted">{{ $order->shipping_address }}</small></td>
                <td>
                    <ul class="mb-0 ps-3">
                        @foreach($order->items as $item)
                            <li>{{ $item->product->name }} ({{ $item->quantity }}x)</li>
                        @endforeach
                    </ul>
                </td>
                <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td><span class="badge bg-success">{{ strtoupper($order->status) }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection