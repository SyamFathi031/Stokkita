<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Mechanic::create([
            'name'           => $request->name,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'branch_id'      => $request->branch_id ?: null,
            'type'           => $request->type ?? 'Internal',
            'specialization' => $request->specialization,
            'active_jobs'    => $request->active_jobs ?? 0,
            'status'         => $request->status ?? 'aktif',
        ]);

        return redirect()->back()->with('success', 'Teknisi berhasil ditambahkan.');
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $mechanic->update([
            'name'           => $request->name,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'branch_id'      => $request->branch_id ?: null,
            'type'           => $request->type ?? 'Internal',
            'specialization' => $request->specialization,
            'active_jobs'    => $request->active_jobs ?? 0,
            'status'         => $request->status ?? 'aktif',
        ]);

        return redirect()->back()->with('success', 'Teknisi berhasil diupdate.');
    }

    public function destroy(Mechanic $mechanic)
    {
        $mechanic->delete();

        return redirect()->back()->with('success', 'Teknisi berhasil dihapus.');
    }
}