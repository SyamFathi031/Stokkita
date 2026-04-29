<?php

namespace App\Http\Controllers;

use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    // =============================================
    // SIMPAN PENYESUAIAN BARU (status: draft)
    // =============================================
    public function store(Request $request)
    {
        $request->validate([
            'warehouse_id'    => 'required',
            'reason'          => 'required',
            'date'            => 'required|date',
            'items'           => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty_after'  => 'required|integer|min:0',
        ]);

        $adjustment = StockAdjustment::create([
            'number'       => StockAdjustment::generateNumber(),
            'date'         => $request->date,
            'warehouse_id' => $request->warehouse_id,
            'reason'       => $request->reason,
            'note'         => $request->note,
            'status'       => 'draft',
            'created_by'   => auth()->id(),
        ]);

        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            StockAdjustmentItem::create([
                'adjustment_id' => $adjustment->id,
                'product_id'    => $product->id,
                'qty_before'    => $product->stock,
                'qty_after'     => $item['qty_after'],
                'qty_diff'      => $item['qty_after'] - $product->stock,
                'note'          => $item['note'] ?? null,
            ]);
        }

        return redirect()->back()->with('success', 'Penyesuaian berhasil dibuat.');
    }

    // =============================================
    // SUBMIT KE MENUNGGU APPROVAL
    // =============================================
    public function submit(StockAdjustment $adjustment)
    {
        if ($adjustment->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya draft yang bisa disubmit.');
        }

        $adjustment->update(['status' => 'menunggu']);
        return redirect()->back()->with('success', 'Penyesuaian diajukan untuk persetujuan.');
    }

    // =============================================
    // SETUJUI → stok langsung berubah
    // =============================================
    public function approve(StockAdjustment $adjustment)
    {
        if ($adjustment->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Hanya status menunggu yang bisa disetujui.');
        }

        foreach ($adjustment->items as $item) {
            $product = $item->product;

            // Catat riwayat pergerakan stok
            StockMovement::create([
                'product_id'   => $product->id,
                'warehouse_id' => $adjustment->warehouse_id,
                'type'         => $item->qty_diff >= 0 ? 'masuk' : 'keluar',
                'qty'          => abs($item->qty_diff),
                'stock_before' => $product->stock,
                'stock_after'  => $item->qty_after,
                'note'         => 'Penyesuaian stok #' . $adjustment->number,
                'user_id'      => auth()->id(),
            ]);

            // Update stok produk
            $product->update(['stock' => $item->qty_after]);
        }

        $adjustment->update([
            'status'      => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Penyesuaian disetujui dan stok diperbarui.');
    }

    // =============================================
    // TOLAK
    // =============================================
    public function reject(StockAdjustment $adjustment)
    {
        if ($adjustment->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Hanya status menunggu yang bisa ditolak.');
        }

        $adjustment->update(['status' => 'ditolak']);
        return redirect()->back()->with('success', 'Penyesuaian ditolak.');
    }

    // =============================================
    // HAPUS (hanya draft)
    // =============================================
    public function destroy(StockAdjustment $adjustment)
    {
        if ($adjustment->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya draft yang bisa dihapus.');
        }

        $adjustment->items()->delete();
        $adjustment->delete();
        return redirect()->back()->with('success', 'Penyesuaian dihapus.');
    }

    // =============================================
    // AMBIL DETAIL (untuk modal detail)
    // =============================================
    public function show(StockAdjustment $adjustment)
    {
        $adjustment->load('items.product', 'warehouse', 'creator', 'approver');
        return response()->json($adjustment);
    }
}