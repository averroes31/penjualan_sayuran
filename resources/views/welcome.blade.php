<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SayurKu - Aplikasi Penjualan Sayur</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            padding: 60px 50px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
            width: 100%;
            animation: fadeIn 1.2s ease;
        }

        h1 {
            color: #2E7D32;
            font-size: 32px;
            margin-bottom: 15px;
        }

        p {
            color: #555;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .btn:hover {
            background: #2E7D32;
            transform: scale(1.05);
        }

        .icon {
            font-size: 60px;
            margin-bottom: 20px;
        }

        footer {
            margin-top: 40px;
            font-size: 13px;
            color: #888;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="icon">🥬</div>
    <h1>SayurKu</h1>
    <p>
        Selamat datang di aplikasi penjualan sayur modern.  
        Kelola produk, keranjang, dan pesanan dengan mudah dan cepat.
    </p>

    <a href="/login" class="btn">Masuk ke Aplikasi</a>

    <footer>
        <br>
        Laravel 12 berjalan dengan baik 🚀
    </footer>
</div>

</body>
</html>
