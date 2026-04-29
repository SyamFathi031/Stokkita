<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Role;

class RoleController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string'
        ]);

        if (!isset($validated['color'])) {
            $validated['color'] = 'gray';
        }

        if (!isset($validated['permissions'])) {
            $validated['permissions'] = [];
        }

        Role::create($validated);

        return back()->with('success', 'Role berhasil ditambahkan.');
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string'
        ]);

        if (!isset($validated['permissions'])) {
            $validated['permissions'] = [];
        }

        $role->update($validated);

        return back()->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus role yang masih memiliki pengguna.');
        }

        $role->delete();
        return back()->with('success', 'Role berhasil dihapus.');
    }
}
