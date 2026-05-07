<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #ffdde1, #c1c8ff);
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #444;
        }

        .icon {
            text-align: center;
            font-size: 60px;
        }

        .box {
            margin-top: 20px;
            background: #f5f5f5;
            padding: 15px;
            border-radius: 15px;
        }

        p {
            font-size: 18px;
            color: #555;
        }

        .btn {
            display: block;
            margin-top: 20px;
            text-align: center;
            background: #6c63ff;
            color: white;
            padding: 12px;
            border-radius: 12px;
            text-decoration: none;
        }

        .btn:hover {
            background: #574bdb;
        }

        .print-btn {
            background: #ff7eb3;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="icon">🧾</div>

    <h2>Struk Pembayaran</h2>

    <div class="box">

        <p><b>Produk:</b>
            {{ $order->product->nama_produk }}
        </p>

        <p><b>Jumlah:</b>
            {{ $order->jumlah }}
        </p>

        <p><b>Total:</b>
            Rp {{ number_format($order->total_harga) }}
        </p>

        <p><b>Bayar:</b>
            Rp {{ number_format($order->bayar) }}
        </p>

        <p><b>Kembalian:</b>
            Rp {{ number_format($order->kembalian) }}
        </p>

    </div>

    <a class="btn" href="/orders">
        ← Kembali
    </a>

    <a class="btn print-btn"
       href="#"
       onclick="window.print()">

       🖨 Cetak Struk

    </a>

</div>

</body>
</html>