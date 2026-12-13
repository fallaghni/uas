<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
            return redirect()->route('store.index')->with('error', 'Keranjang kosong.');
        }

        try {
            DB::transaction(function () use ($request, $cart) {
                $totalPrice = 0;

                foreach ($cart as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['id']);
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stok {$product->name} hanya tersisa {$product->stock} pcs.");
                    }
                    $totalPrice += $product->price * $item['quantity'];
                }

                $order = Order::create([
                    'invoice_number'   => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id'          => Auth::id(),
                    'total_price'      => $totalPrice,
                    'shipping_address' => $request->shipping_address,
                    'payment_method'   => $request->payment_method,
                    'status'           => 'paid',
                ]);

                foreach ($cart as $item) {
                    $product = Product::findOrFail($item['id']);
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'quantity'   => $item['quantity'],
                        'price'      => $product->price,
                        'subtotal'   => $product->price * $item['quantity'],
                    ]);

                    // Stok otomatis berkurang di database (terlihat langsung di POV Admin)
                    $product->decrement('stock', $item['quantity']);
                }
            });

            session()->forget('cart');
            return redirect()->route('user.orders')->with('success', 'Checkout berhasil! Stok produk telah diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function history()
    {
        $orders = Order::with('items.product')->where('user_id', Auth::id())->latest()->get();
        return view('user.orders', compact('orders'));
    }
}