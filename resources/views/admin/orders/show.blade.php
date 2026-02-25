<!DOCTYPE html>
<html>
<head>
    <title>Detail Order</title>
    <style>
        body{font-family:Segoe UI;background:#eef7ee;padding:30px}
        table{width:100%;border-collapse:collapse;background:white}
        th,td{border:1px solid #ddd;padding:8px}
        th{background:#2e7d32;color:white}
    </style>
</head>
<body>

<h2>🧾 Detail Order #{{ $order->id }}</h2>
<p>Nama: {{ $order->user->name }}</p>
<p>Status: {{ $order->status }}</p>

<form method="POST" action="{{ route('admin.order.status',$order->id) }}">
@csrf
<select name="status">
    <option value="pending">Pending</option>
    <option value="diproses">Diproses</option>
    <option value="dikirim">Dikirim</option>
    <option value="selesai">Selesai</option>
</select>
<button>Update</button>
</form>

<br>

<table>
<tr>
    <th>Produk</th>
    <th>Qty</th>
    <th>Harga</th>
    <th>Subtotal</th>
</tr>
@foreach($order->items as $i)
<tr>
    <td>{{ $i->product->name }}</td>
    <td>{{ $i->qty }}</td>
    <td>Rp {{ number_format($i->price) }}</td>
    <td>Rp {{ number_format($i->qty * $i->price) }}</td>
</tr>
@endforeach
</table>

<br>
<a href="{{ route('admin.dashboard') }}">⬅ Kembali</a>

</body>
</html>