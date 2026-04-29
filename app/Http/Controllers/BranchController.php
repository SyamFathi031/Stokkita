<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required|unique:branches,code',
            'city' => 'required',
        ]);

        Branch::create([
            'name' => $request->name,
            'code' => $request->code,
            'city' => $request->city,
            'status' => 'aktif'
        ]);

        return redirect('/dashboard?page=cabang')
            ->with('success', 'Cabang berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'code' => 'required|unique:branches,code,' . $id,
            'city' => 'required',
        ]);

        $branch->update($request->all());

        return redirect('/dashboard?page=cabang')
            ->with('success', 'Cabang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);
        $branch->delete();

        return redirect('/dashboard?page=cabang')
            ->with('success', 'Cabang berhasil dihapus!');
    }
}
