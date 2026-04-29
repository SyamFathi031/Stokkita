<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    /**
     * Ambil riwayat pergerakan stok untuk 1 produk (dipanggil via fetch/ajax)
     */
    public function history(Request $request, $productId)
    {
        $movements = StockMovement::with(['warehouse', 'user'])
            ->where('product_id', $productId)
            ->orderByDesc('created_at')
            ->take(50)
            ->get();

        return response()->json($movements);
    }
}