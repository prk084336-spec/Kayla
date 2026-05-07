<!DOCTYPE html>
<html>
<head>
    <title>Tambah Order</title>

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

        select,
        input {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border-radius: 12px;
            border: 1px solid #ddd;
            font-size: 15px;

            transition: 0.3s;
        }

        select:focus,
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

        .alert {
            background: #ff6b6b;
            color: white;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="icon">🛒</div>

    <h2>Tambah Order</h2>

    @if(session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    <form action="/orders" method="POST">

        @csrf

        <label>Pilih Produk</label>

        <select name="product_id">

            @foreach($products as $p)

                <option value="{{ $p->id }}">
                    {{ $p->nama_produk }}
                </option>

            @endforeach

        </select>

        <label>Jumlah</label>

        <input type="number"
               name="jumlah"
               placeholder="Masukkan jumlah order">

        <label>Jumlah Uang</label>

        <input type="number"
               name="bayar"
               placeholder="Masukkan uang pembayaran">

        <button class="save-btn" type="submit">
            Simpan Order
        </button>

    </form>

    <a class="back-btn" href="/orders">
        ← Kembali
    </a>

    <div class="footer">
        ✨ Laravel Cashier Orders ✨
    </div>

</div>

</body>
</html>