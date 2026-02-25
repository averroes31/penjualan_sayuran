@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Keranjang Belanja</h2>

    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

    {{-- Tombol Tambah Sayur --}}
    <div style="margin-bottom:15px">
        <a href="{{ url('/shop') }}" style="padding:8px 15px;background:#4CAF50;color:white;text-decoration:none;border-radius:5px">
            ➕ Tambah Sayur
        </a>
    </div>

    @php $grandTotal = 0; @endphp

    <table border="1" cellpadding="10" width="100%">
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>

        @forelse($carts as $cart)
        @php
            $total = $cart->product->price * $cart->qty;
            $grandTotal += $total;
        @endphp
        <tr>
            <td>{{ $cart->product->name }}</td>
            <td>Rp {{ number_format($cart->product->price) }}</td>
            <td>{{ $cart->qty }}</td>
            <td>Rp {{ number_format($total) }}</td>
            <td>
                <form action="{{ route('cart.destroy',$cart->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus item ini?')">
                        ❌ Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" align="center">Keranjang masih kosong</td>
        </tr>
        @endforelse
    </table>

    <h3 style="margin-top:20px">Total Bayar: Rp {{ number_format($grandTotal) }}</h3>

    {{-- Form Checkout --}}
    @if($grandTotal > 0)
    <form action="{{ route('checkout') }}" method="POST">
        @csrf
        <div style="margin-top:15px">
            <label>Alamat Pengiriman</label><br>
            <textarea name="address" required style="width:100%;height:80px"></textarea>
        </div>

        <button type="submit" style="margin-top:10px;padding:10px 20px;background:#2196F3;color:white;border:none;border-radius:5px">
            ✅ Checkout Sekarang
        </button>
    </form>
    @endif
</div>
@endsection
