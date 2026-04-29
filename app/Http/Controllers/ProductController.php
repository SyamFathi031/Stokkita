<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/dashboard?page=products')->with('success', 'Barang berhasil dihapus!');
    }

    // Simpan barang baru ke database
    public function store(Request $request) {
    $request->validate([
        'name'           => 'required',
        'sku'            => 'required|unique:products',
        'purchase_price' => 'nullable|numeric',
        'selling_price'  => 'nullable|numeric',
        'stock'          => 'required|integer',
    ]);

    // Sistem akan mencocokkan input form ke kolom database yang benar
    Product::create($request->all());

    return redirect('/dashboard?page=products')->with('success', 'Barang berhasil ditambah!');
}

public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);
    
    $request->validate([
        'name'           => 'required',
        'sku'            => 'required|unique:products,sku,' . $id,
        'purchase_price' => 'nullable|numeric',
        'selling_price'  => 'nullable|numeric',
        'stock'          => 'required|integer',
    ]);

    $product->update($request->all());

    return redirect('/dashboard?page=products')->with('success', 'Produk berhasil diperbarui!');
}
}