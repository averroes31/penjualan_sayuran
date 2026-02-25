<!DOCTYPE html>
<html>
<head>
<title>Toko Sayur</title>
<style>
body{
    font-family: Arial;
    background:#e8f5e9;
}
.header{
    background:#2e7d32;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}
.grid{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    padding:20px;
}
.card{
    background:white;
    border-radius:10px;
    padding:15px;
    box-shadow:0 5px 10px rgba(0,0,0,.1);
}
button{
    background:#2e7d32;
    color:white;
    border:none;
    padding:8px 15px;
    border-radius:20px;
}
a{color:white;text-decoration:none;}
</style>
</head>
<body>

<div class="header">
    <div>🥬 SayurKu</div>
    <div>
        <a href="/cart">Keranjang</a> |
        <a href="/logout">Logout</a>
    </div>
</div>

<div class="grid">
@foreach($products as $p)
<div class="card">
    <h3>{{ $p->name }}</h3>
    <p>Rp {{ number_format($p->price) }}</p>

    <form method="POST" action="/cart/{{ $p->id }}">
        @csrf
        <button>+ Keranjang</button>
    </form>
</div>
@endforeach
</div>

</body>
</html>
