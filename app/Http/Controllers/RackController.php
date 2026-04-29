<?php

namespace App\Http\Controllers;

use App\Models\Rack;
use Illuminate\Http\Request;

class RackController extends Controller
{
    /**
     * Menyimpan data rak baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:racks,code',
            'name' => 'required',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        Rack::create([
            'code' => $request->code,
            'name' => $request->name,
            'warehouse_id' => $request->warehouse_id,
            'category' => $request->category,
            'capacity' => $request->capacity ?? 0,
            'status' => 'Aktif',
        ]);

        return redirect()->back()->with('success', 'Rak berhasil ditambahkan!');
    }

    /**
     * Memperbarui data rak yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $rack = Rack::findOrFail($id);

        $request->validate([
            'code' => 'required|unique:racks,code,' . $id,
            'name' => 'required',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        $rack->update($request->all());

        return redirect()->back()->with('success', 'Data rak berhasil diperbarui!');
    }

    /**
     * Menghapus data rak dari database.
     */
    public function destroy($id)
    {
        $rack = Rack::findOrFail($id);
        $rack->delete();

        return redirect()->back()->with('success', 'Rak berhasil dihapus!');
    }
}