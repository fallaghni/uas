<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method'   => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('store.index')->with('error', 'Keranjang belanja kosong.');
        }

        $totalPrice = 0;

        // 1. Cek ketersediaan stok setiap produk di keranjang
        foreach ($cart as $item) {
            $product = Product::findOrFail($item['id']);
            if ($product->stock < $item['quantity']) {
                return back()->with('error', "Stok {$product->name} hanya tersisa {$product->stock} pcs.");
            }
            $totalPrice += $product->price * $item['quantity'];
        }

        // 2. Simpan data transaksi utama ke tabel orders
        $order = Order::create([
            'invoice_number'   => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
            'user_id'          => Auth::id(),
            'total_price'      => $totalPrice,
            'shipping_address' => $request->shipping_address,
            'payment_method'   => $request->payment_method,
            'status'           => 'paid',
        ]);

        // 3. Simpan rincian barang ke order_items & kurangi stok produk di database
        foreach ($cart as $item) {
            $product = Product::findOrFail($item['id']);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => $item['quantity'],
                'price'      => $product->price,
                'subtotal'   => $product->price * $item['quantity'],
            ]);

            $product->decrement('stock', $item['quantity']);
        }

        // 4. Kosongkan session keranjang
        session()->forget('cart');

        return redirect()->route('user.orders')->with('success', 'Checkout berhasil! Stok produk telah diperbarui.');
    }

    public function history()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->latest()->get();
        return view('user.orders', compact('orders'));
    }
}