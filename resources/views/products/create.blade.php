<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #ffdde1, #c1c8ff);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: rgba(255,255,255,0.9);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);

            transition: 0.4s;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }

        .icon {
            text-align: center;
            font-size: 70px;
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

        h2 {
            text-align: center;
            color: #444;
            margin-bottom: 20px;
            font-size: 32px;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #555;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border-radius: 12px;
            border: 1px solid #ddd;
            font-size: 15px;

            transition: 0.3s;
        }

        input:focus {
            border-color: #6c63ff;
            outline: none;
            box-shadow: 0 0 10px rgba(108,99,255,0.3);
        }

        .save-btn {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            border: none;
            border-radius: 12px;
            background: #ff7eb3;
            color: white;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;

            transition: 0.3s;
        }

        .save-btn:hover {
            background: #ff4f91;
            transform: scale(1.03);
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 18px;
            text-decoration: none;
            background: #6c63ff;
            color: white;
            padding: 10px;
            border-radius: 12px;

            transition: 0.3s;
        }

        .back-btn:hover {
            background: #574bdb;
            transform: scale(1.03);
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="icon">🛍️</div>

    <h2>Tambah Produk</h2>

    <form action="/products" method="POST">

        @csrf

        <label>Nama Produk</label>
        <input type="text"
               name="nama_produk"
               placeholder="Masukkan nama produk">

        <label>Harga</label>
        <input type="number"
               name="harga"
               placeholder="Masukkan harga">

        <label>Stok</label>
        <input type="number"
               name="stok"
               placeholder="Masukkan stok">

        <button class="save-btn" type="submit">
            Simpan Produk
        </button>

    </form>

    <a class="back-btn" href="/products">
        ← Kembali
    </a>

    <div class="footer">
        ✨ Laravel Cashier Product ✨
    </div>

</div>

</body>
</html>