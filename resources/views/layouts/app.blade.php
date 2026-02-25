<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SayurKu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#e8f5e9}
.navbar{background:#66bb6a}
.card{border-radius:15px}
.btn-green{background:#66bb6a;color:white}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand" href="/">🥬 SayurKu</a>
@auth
<a class="btn btn-light" href="/products/create">Tambah Sayur</a>
@endauth
@guest
<a class="btn btn-light" href="/login">Login</a>
@endguest
</div>
</nav>
<div class="container mt-4">
@yield('content')
</div>
</body>
</html>
