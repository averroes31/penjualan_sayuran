<!DOCTYPE html>
<html>
<head>
    <title>Admin Orders</title>
    <style>
        body{font-family:Segoe UI;background:#f4f6f9;padding:30px}
        table{width:100%;border-collapse:collapse;background:white}
        th,td{border:1px solid #ddd;padding:8px}
        th{background:#2e7d32;color:white}
        a{color:white;text-decoration:none}
        .btn{padding:5px 10px;border-radius:5px}
        .detail{background:#2e7d32}
        .hapus{background:#c62828}
    </style>
</head>
<body>

<h2>📦 Daftar Order</h2>

<table>
    <tr>
        <th>No</th>
        <th>ID</th>
        <th>User</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    @foreach($orders as $o)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>#{{ $o->id }}</td>
        <td>{{ $o->user->name }}</td>
        <td>Rp {{ number_format($o->total) }}</td>
        <td>{{ $o->status }}</td>
        <td>
            <a href="{{ route('admin.order.show',$o->id) }}" class="btn detail">Detail</a>
            <form method="POST" action="{{ route('admin.order.destroy',$o->id) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn hapus">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>