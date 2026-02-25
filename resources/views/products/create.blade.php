@extends('layouts.app')
@section('content')
<div class="card p-4 shadow">
<h3>Tambah Sayuran</h3>
<form action="/products" method="POST" enctype="multipart/form-data">
@csrf
<input type="text" name="name" class="form-control mb-2" placeholder="Nama sayur">
<input type="number" name="price" class="form-control mb-2" placeholder="Harga">
<textarea name="description" class="form-control mb-2" placeholder="Deskripsi"></textarea>
<input type="file" name="image" class="form-control mb-2">
<button class="btn btn-green">Simpan</button>
</form>
</div>
@endsection

