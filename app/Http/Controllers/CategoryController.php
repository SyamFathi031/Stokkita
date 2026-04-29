<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Tambahkan fungsi store ini
    public function store(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        // Simpan ke database
        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'status' => 'Aktif', // Status default
        ]);

        // Redirect kembali ke halaman kategori di dashboard
        return redirect('/dashboard?page=kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }
    
public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $request->validate([
        'name' => 'required'
    ]);

    $category->update($request->all());

    return back()->with('success', 'Kategori berhasil diupdate');
}

    // Siapkan juga fungsi destroy untuk hapus
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect('/dashboard?page=kategori')->with('success', 'Kategori berhasil dihapus!');
    }
}