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
            @forelse($orders as $order)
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
            @empty
            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi penjualan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection