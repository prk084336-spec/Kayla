<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>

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

        label {
            display: block;
            margin-top: 15px;
            color: #555;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 10px;
            border: 1px solid #ddd;
            transition: 0.3s;
        }

        input:focus {
            border-color: #6c63ff;
            outline: none;
            box-shadow: 0 0 10px rgba(108,99,255,0.3);
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #ff9f43;
            color: white;
            font-size: 16px;
            cursor: pointer;

            transition: 0.3s;
        }

        button:hover {
            background: #ff7f00;
            transform: scale(1.03);
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #6c63ff;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="icon">✏️</div>

    <h2>Edit Produk</h2>

    <form action="/products/{{ $product->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ $product->nama_produk }}">

        <label>Harga</label>
        <input type="number" name="harga" value="{{ $product->harga }}">

        <label>Stok</label>
        <input type="number" name="stok" value="{{ $product->stok }}">

        <button type="submit">Update Produk</button>
    </form>

    <a href="/products">← Kembali</a>

</div>

</body>
</html>