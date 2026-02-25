<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Sayur</title>
    <style>
        body {
            margin:0;
            font-family: 'Segoe UI', sans-serif;
            background:#eef7ee;
        }

        header {
            background:#2e7d32;
            color:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .container {
            padding:30px;
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(200px,1fr));
            gap:20px;
        }

        .card {
            background:white;
            border-radius:10px;
            padding:15px;
            box-shadow:0 4px 10px rgba(0,0,0,.1);
            text-align:center;
        }

        .card img {
            width:150px;
            height:150px;
            object-fit:cover;
            border-radius:8px;
            margin-bottom:10px;
        }

        .card h3 {
            margin:10px 0;
        }

        .price {
            color:#2e7d32;
            font-weight:bold;
        }

        button {
            background:#2e7d32;
            color:white;
            border:none;
            padding:8px 15px;
            border-radius:6px;
            cursor:pointer;
            margin-top:5px;
        }

        button:hover {
            background:#256628;
        }

        .btn-delete {
            background:#c62828;
        }

        .btn-delete:hover {
            background:#b71c1c;
        }
    </style>
</head>
<body>

<header>
    <h2>🥬 SayurKu</h2>
    <div>
        <a href="{{ route('cart.index') }}" style="color:white;">Keranjang</a> |
        <a href="{{ route('logout') }}" style="color:white;">Logout</a>
    </div>
</header>

<div class="container">
    @foreach($products as $p)
        <div class="card">

            {{-- GAMBAR PRODUK --}}
            @if($p->image)
                <img src="{{ asset('images/'.$p->image) }}" alt="{{ $p->name }}">
            @else
                <img src="{{ asset('images/default.jpg') }}" alt="default">
            @endif

            <h3>{{ $p->name }}</h3>
            <p class="price">Rp {{ number_format($p->price) }}</p>
            <p>Stok: {{ $p->stock }}</p>

            <!-- Tambah ke Keranjang -->
            <form method="POST" action="{{ route('cart.add',$p->id) }}">
                @csrf
                <button type="submit">Tambah ke Keranjang</button>
            </form>

            <!-- HAPUS hanya untuk USER -->
            @auth
                @if(auth()->user()->role == 'user')
                    <form method="POST" action="{{ route('products.destroy', $p->id) }}" 
                          onsubmit="return confirm('Yakin mau hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Hapus</button>
                    </form>
                @endif
            @endauth

        </div>
    @endforeach

    @if($products->count() == 0)
        <p>Tidak ada produk.</p>
    @endif
</div>

</body>
</html>