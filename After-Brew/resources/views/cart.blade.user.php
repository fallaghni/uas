@extends('layouts.user')

@section('content')
<h3 class="fw-bold mb-4">Keranjang Belanja & Checkout</h3>

@if(count($cart) > 0)
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm p-3">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                        <tr>
                            <td class="fw-bold">{{ $item['name'] }} ({{ $item['weight'] }}g)</td>
                            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td class="fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold mb-3">Detail Pengiriman</h5>
            <form action="{{ route('checkout.process') }}" method="POST" id="formCheckout">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Alamat Pengiriman</label>
                    <textarea name="shipping_address" class="form-control" rows="3" required>{{ Auth::user()->address }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select">
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                        <option value="COD">COD</option>
                    </select>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                    <span>Total:</span>
                    <span class="text-success">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <button type="submit" class="btn btn-success w-100 fw-bold">Checkout Sekarang</button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('formCheckout').addEventListener('submit', function(e) {
    if (!confirm('Konfirmasi checkout pesanan sekarang?')) {
        e.preventDefault();
    }
});
</script>
@else
    <div class="alert alert-info">Keranjang masih kosong. <a href="{{ route('store.index') }}">Belanja sekarang</a>.</div>
@endif
@endsection