<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function store(Request $r)
    {
        Warehouse::create($r->all());
        return back();
    }

    public function update(Request $r, $id)
    {
        $w = Warehouse::findOrFail($id);
        $w->update($r->all());
        return back();
    }

    public function destroy($id)
    {
        Warehouse::destroy($id);
        return back();
    }
}
