<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #ffdde1, #c1c8ff);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: rgba(255,255,255,0.9);
            padding: 25px;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);

            transition: 0.4s;
        }

        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            color: #444;
            margin-bottom: 20px;
            font-size: 35px;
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

        .top-menu {
            text-align: center;
            margin-bottom: 20px;
        }

        .top-menu a {
            text-decoration: none;
            background: #6c63ff;
            color: white;
            padding: 10px 16px;
            border-radius: 12px;
            margin: 5px;
            display: inline-block;

            transition: 0.3s;
        }

        .top-menu a:hover {
            background: #574bdb;
            transform: scale(1.08);
        }

        .add-btn {
            display: inline-block;
            margin-bottom: 15px;
            background: #ff7eb3;
            color: white;
            padding: 12px 18px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;

            transition: 0.3s;
        }

        .add-btn:hover {
            background: #ff4f91;
            transform: scale(1.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 15px;
        }

        th {
            background: #6c63ff;
            color: white;
            padding: 15px;
            font-size: 16px;
        }

        td {
            background: white;
            padding: 14px;
            text-align: center;
            transition: 0.3s;
        }

        tr:hover td {
            background: #f3f1ff;
            transform: scale(1.01);
        }

        .detail-btn {
            background: #1dd1a1;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            margin-right: 5px;
            display: inline-block;

            transition: 0.3s;
        }

        .detail-btn:hover {
            background: #10ac84;
            transform: scale(1.08);
        }

        .edit-btn {
            background: #feca57;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            margin-right: 5px;
            display: inline-block;

            transition: 0.3s;
        }

        .edit-btn:hover {
            background: #ff9f43;
            transform: scale(1.08);
        }

        .delete-btn {
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;

            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #ee5253;
            transform: scale(1.08);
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

    <h2>Cashier Product</h2>

    <div class="top-menu">
        <a href="/products">Produk</a>
        <a href="/orders">Orders</a>
    </div>

    <a class="add-btn" href="/products/create">
        + Tambah Produk
    </a>

    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach($products as $p)

        <tr>
            <td>{{ $p->nama_produk }}</td>

            <td>
                Rp {{ number_format($p->harga) }}
            </td>

            <td>{{ $p->stok }}</td>

            <td>

                <a class="detail-btn"
                   href="/products/{{ $p->id }}">
                   Detail
                </a>

                <a class="edit-btn"
                   href="/products/{{ $p->id }}/edit">
                   Edit
                </a>

                <form action="/products/{{ $p->id }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        class="delete-btn"
                        type="submit"

                        onclick="return confirm('Yakin ingin menghapus produk ini?')">

                        Hapus

                    </button>

                </form>

            </td>
        </tr>

        @endforeach

    </table>

    <div class="footer">
        ✨ Laravel CRUD Cashier App ✨
    </div>

</div>

</body>
</html>
```
