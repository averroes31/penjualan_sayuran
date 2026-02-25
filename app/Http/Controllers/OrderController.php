<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Tampilkan daftar pesanan user
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->get();
        return view('orders.index', compact('orders'));
    }

    // Proses checkout
    public function checkout(Request $request)
    {
        $request->validate([
            'address' => 'required'
        ]);

        $carts = Cart::where('user_id', Auth::id())
                    ->with('product')
                    ->get();

        if ($carts->count() == 0) {
            return back()->with('error', 'Keranjang kosong');
        }

        $total = 0;
        foreach ($carts as $c) {
            $total += $c->product->price * $c->qty;
        }

        DB::transaction(function () use ($request, $total, $carts) {

            $order = Order::create([
                'user_id' => Auth::id(),
                'total'   => $total,
                'status'  => 'pending',
                'address' => $request->address,
            ]);

            foreach ($carts as $c) {
                $order->items()->create([
                    'product_id' => $c->product_id,
                    'qty'        => $c->qty,
                    'price'      => $c->product->price,
                ]);
            }

            Cart::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('orders.index')
                         ->with('success', 'Checkout berhasil');
    }
}
