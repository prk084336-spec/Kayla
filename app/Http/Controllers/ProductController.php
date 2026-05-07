<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // READ (tampilkan semua)
    public function index()
    {
        $products = Products::all();
        return view('products.index', compact('products'));
    }

    // FORM CREATE
    public function create()
    {
        return view('products.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|integer',
            'stok' => 'required|integer'
        ]);

        Products::create($request->all());

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan');
    }

    // DETAIL
    public function show($id)
    {
        $product = Products::findOrFail($id);
        return view('products.show', compact('product'));
    }

    // FORM EDIT
    public function edit($id)
    {
        $product = Products::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|integer',
            'stok' => 'required|integer'
        ]);

        $product = Products::findOrFail($id);
        $product->update($request->all());

        return redirect('/products')->with('success', 'Produk berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        Products::destroy($id);
        return redirect('/products')->with('success', 'Produk berhasil dihapus');
    }
}