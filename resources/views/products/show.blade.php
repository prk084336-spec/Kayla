<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #fbc2eb, #a6c1ee);
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: rgba(255,255,255,0.9);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);

            transition: 0.4s;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            color: #444;
        }

        .icon {
            text-align: center;
            font-size: 60px;
            margin-bottom: 10px;

            animation: float 2s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        .card {
            background: #fff;
            padding: 15px;
            border-radius: 15px;
            margin-top: 15px;
        }

        p {
            font-size: 18px;
            color: #555;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            background: #6c63ff;
            color: white;
            padding: 10px;
            border-radius: 10px;

            transition: 0.3s;
        }

        a:hover {
            background: #574bdb;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">

    <div class="icon">🛍️</div>

    <h2>Detail Produk</h2>

    <div class="card">
        <p><b>Nama Produk:</b> {{ $product->nama_produk }}</p>
        <p><b>Harga:</b> Rp {{ number_format($product->harga) }}</p>
        <p><b>Stok:</b> {{ $product->stok }}</p>
    </div>

    <a href="/products">← Kembali</a>

</div>

</body>
</html>