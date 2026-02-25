<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SayurKu - Beranda</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: white;
            padding: 50px;
            border-radius: 15px;
            width: 450px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0,0,0,.25);
        }

        h1 {
            color: #27ae60;
            margin-bottom: 10px;
        }

        p {
            color: #444;
            margin-bottom: 25px;
        }

        a {
            display: block;
            margin-top: 12px;
            padding: 12px;
            border-radius: 8px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover {
            background: #219150;
        }

        .logout {
            background: #e74c3c;
        }

        .logout:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>🥬 SayurKu</h1>
    <p>Selamat datang <b>{{ auth()->user()->name }}</b></p>
    <p>Aplikasi Penjualan Sayur</p>

    <a href="{{ route('shop.index') }}">🛒 Mulai Belanja</a>
    <a href="{{ route('cart.index') }}">🧺 Keranjang</a>
    <a href="{{ route('orders.index') }}">📦 Pesanan</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout" style="width:100%;border:none;padding:12px;border-radius:8px;color:white;font-weight:bold;cursor:pointer">
            🚪 Logout
        </button>
    </form>
</div>

</body>
</html>
