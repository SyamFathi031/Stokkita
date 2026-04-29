<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Fungsi untuk menyimpan data supplier baru
    public function store(Request $request)
    {
        // Validasi input sesuai form di modal
        $request->validate([
            'name'  => 'required|string|max:255',
            'code'  => 'required|string|unique:suppliers,code',
            'terms' => 'nullable|integer',
        ]);

        // Simpan data ke database
        Supplier::create($request->all());

        // Redirect kembali ke halaman supplier di dashboard
        return redirect('/dashboard?page=supplier')->with('success', 'Supplier berhasil ditambahkan!');
    }

    // Fungsi hapus (untuk ikon tempat sampah)
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return redirect('/dashboard?page=supplier')->with('success', 'Supplier berhasil dihapus!');
    }
}