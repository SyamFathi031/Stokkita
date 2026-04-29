<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // =============================================
    // SIMPAN JASA BARU
    // =============================================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku'  => 'nullable|string|unique:services,sku',
        ]);

        Service::create([
            'name'            => $request->name,
            'sku'             => $request->sku,
            'category'        => $request->category,
            'type'            => $request->type,
            'estimation'      => $request->estimation,
            'production_cost' => $request->production_cost ?? 0,
            'selling_price'   => $request->selling_price ?? 0,
            'status'          => $request->status ?? 'aktif',
        ]);

        return redirect()->back()->with('success', 'Jasa berhasil ditambahkan.');
    }

    // =============================================
    // UPDATE JASA
    // =============================================
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku'  => 'nullable|string|unique:services,sku,' . $service->id,
        ]);

        $service->update([
            'name'            => $request->name,
            'sku'             => $request->sku,
            'category'        => $request->category,
            'type'            => $request->type,
            'estimation'      => $request->estimation,
            'production_cost' => $request->production_cost ?? 0,
            'selling_price'   => $request->selling_price ?? 0,
            'status'          => $request->status ?? 'aktif',
        ]);

        return redirect()->back()->with('success', 'Jasa berhasil diupdate.');
    }

    // =============================================
    // HAPUS JASA
    // =============================================
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->back()->with('success', 'Jasa berhasil dihapus.');
    }
}