@extends('layouts.user')

@section('content')
<h3 class="fw-bold mb-4">Riwayat Pesanan Saya</h3>
@forelse($orders as $order)
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between bg-white">
            <span class="fw-bold text-primary">{{ $order->invoice_number }}</span>
            <span class="badge bg-success">{{ strtoupper($order->status) }}</span>
        </div>
        <div class="card-body">
            <ul class="mb-2">
                @foreach($order->items as $item)
                    <li>{{ $item->product->name }} — {{ $item->quantity }}x (Rp {{ number_format($item->subtotal, 0, ',', '.') }})</li>
                @endforeach
            </ul>
            <p class="mb-0 fw-bold">Total Bayar: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        </div>
    </div>
@empty
    <div class="alert alert-info">Belum ada riwayat transaksi.</div>
@endforelse
@endsection