<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart.index', compact('carts'));
    }

    public function add($id)
    {
        DB::beginTransaction();

        try {
            $product = Product::findOrFail($id);

            // CEK STOK
            if ($product->stock <= 0) {
                return redirect()->back()->with('error','Stok produk habis');
            }

            // KURANGI STOK LANGSUNG
            $product->stock -= 1;
            $product->save();

            $cart = Cart::where('user_id', Auth::id())
                        ->where('product_id', $id)
                        ->first();

            if ($cart) {
                $cart->qty += 1;
                $cart->save();
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $id,
                    'qty' => 1
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success','Produk ditambahkan ke keranjang');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error','Gagal menambahkan produk');
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $cart = Cart::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            // KEMBALIKAN STOK
            $product = Product::find($cart->product_id);
            if ($product) {
                $product->stock += $cart->qty;
                $product->save();
            }

            $cart->delete();

            DB::commit();

            return redirect()->back()->with('success','Item dihapus dari keranjang');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error','Gagal menghapus item');
        }
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'address' => 'required'
        ]);

        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->count() == 0) {
            return redirect('/cart')->with('error','Keranjang kosong');
        }

        $total = 0;
        foreach ($carts as $cart) {
            $total += $cart->product->price * $cart->qty;
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'address' => $request->address,
            'total' => $total,
            'status' => 'pending'
        ]);

        // STOK TIDAK DIKURANGI LAGI (karena sudah dikurangi saat add)

        Cart::where('user_id', Auth::id())->delete();

        return redirect('/orders')->with('success','Checkout berhasil');
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->get();
        return view('orders.index', compact('orders'));
    }

    // ============================
    // BATALKAN PESANAN (ORDER) OLEH USER
    // ============================
    public function cancelOrder($id)
    {
        $order = Order::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

        if ($order->status == 'done') {
            return redirect()->back()->with('error','Pesanan sudah selesai, tidak bisa dibatalkan');
        }

        $order->status = 'cancel';
        $order->save();

        return redirect()->back()->with('success','Pesanan berhasil dibatalkan');
    }

    // ============================
    // HAPUS PESANAN (ORDER) OLEH USER
    // ============================
    public function destroyOrder($id)
    {
        $order = Order::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

        $order->delete();

        return redirect()->back()->with('success','Pesanan berhasil dihapus');
    }
}