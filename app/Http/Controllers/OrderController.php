<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Products;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // READ
    public function index()
    {
        $orders = Orders::with('product')->get();

        return view('orders.index', compact('orders'));
    }

    // FORM CREATE
    public function create()
    {
        $products = Products::all();

        return view('orders.create', compact('products'));
    }

    // SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'bayar' => 'required|integer|min:1'
        ]);

        // ambil produk
        $product = Products::findOrFail($request->product_id);

        // cek stok
        if ($request->jumlah > $product->stok) {

            return back()->with(
                'error',
                'Stok produk tidak cukup!'
            );
        }

        // hitung total
        $total = $product->harga * $request->jumlah;

        // cek uang bayar
        if ($request->bayar < $total) {

            return back()->with(
                'error',
                'Uang pembayaran kurang!'
            );
        }

        // hitung kembalian
        $kembalian = $request->bayar - $total;

        // simpan order
        $order = Orders::create([
            'product_id' => $request->product_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $total,
            'bayar' => $request->bayar,
            'kembalian' => $kembalian
        ]);

        // kurangi stok
        $product->stok = $product->stok - $request->jumlah;

        $product->save();

        return redirect('/orders/' . $order->id);
    }

    // DETAIL STRUK
    public function show($id)
    {
        $order = Orders::with('product')->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    // FORM EDIT
    public function edit($id)
    {
        $order = Orders::findOrFail($id);

        $products = Products::all();

        return view('orders.edit', compact('order', 'products'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required',
            'jumlah' => 'required|integer|min:1'
        ]);

        $order = Orders::findOrFail($id);

        $product = Products::findOrFail($request->product_id);

        // update total harga
        $order->update([
            'product_id' => $request->product_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $product->harga * $request->jumlah
        ]);

        return redirect('/orders')
            ->with('success', 'Order berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        Orders::destroy($id);

        return redirect('/orders')
            ->with('success', 'Order berhasil dihapus');
    }
}