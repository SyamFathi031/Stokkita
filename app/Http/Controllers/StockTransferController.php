<?php

namespace App\Http\Controllers;

use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;

class StockTransferController extends Controller
{
    // =============================================
    // SIMPAN TRANSFER BARU (status: draft)
    // =============================================
    public function store(Request $request)
    {
        $request->validate([
            'from_warehouse_id' => 'required|different:to_warehouse_id',
            'to_warehouse_id'   => 'required',
            'date'              => 'required|date',
            'items'             => 'required|array|min:1',
            'items.*.product_id'=> 'required|exists:products,id',
            'items.*.qty'       => 'required|integer|min:1',
        ]);

        $transfer = StockTransfer::create([
            'number'            => StockTransfer::generateNumber(),
            'date'              => $request->date,
            'from_warehouse_id' => $request->from_warehouse_id,
            'to_warehouse_id'   => $request->to_warehouse_id,
            'note'              => $request->note,
            'status'            => 'draft',
            'created_by'        => auth()->id(),
        ]);

        foreach ($request->items as $item) {
            StockTransferItem::create([
                'transfer_id' => $transfer->id,
                'product_id'  => $item['product_id'],
                'qty'         => $item['qty'],
                'note'        => $item['note'] ?? null,
            ]);
        }

        return redirect()->back()->with('success', 'Transfer berhasil dibuat.');
    }

    // =============================================
    // SUBMIT KE MENUNGGU APPROVAL
    // =============================================
    public function submit(StockTransfer $transfer)
    {
        if ($transfer->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya draft yang bisa disubmit.');
        }

        $transfer->update(['status' => 'menunggu']);
        return redirect()->back()->with('success', 'Transfer diajukan untuk persetujuan.');
    }

    // =============================================
    // SETUJUI → stok berubah
    // =============================================
    public function approve(StockTransfer $transfer)
    {
        if ($transfer->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Hanya status menunggu yang bisa disetujui.');
        }

        foreach ($transfer->items as $item) {
            $product = $item->product;

            // Catat stok keluar dari gudang asal
            StockMovement::create([
                'product_id'   => $product->id,
                'warehouse_id' => $transfer->from_warehouse_id,
                'type'         => 'keluar',
                'qty'          => $item->qty,
                'stock_before' => $product->stock,
                'stock_after'  => $product->stock - $item->qty,
                'note'         => 'Transfer stok #' . $transfer->number . ' (keluar)',
                'user_id'      => auth()->id(),
            ]);

            // Update stok produk (kurangi)
            $product->decrement('stock', $item->qty);

            // Catat stok masuk ke gudang tujuan
            StockMovement::create([
                'product_id'   => $product->id,
                'warehouse_id' => $transfer->to_warehouse_id,
                'type'         => 'masuk',
                'qty'          => $item->qty,
                'stock_before' => $product->stock,
                'stock_after'  => $product->stock + $item->qty,
                'note'         => 'Transfer stok #' . $transfer->number . ' (masuk)',
                'user_id'      => auth()->id(),
            ]);

            // Update stok produk (tambah)
            $product->increment('stock', $item->qty);
        }

        $transfer->update([
            'status'      => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Transfer disetujui dan stok diperbarui.');
    }

    // =============================================
    // TOLAK
    // =============================================
    public function reject(StockTransfer $transfer)
    {
        if ($transfer->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Hanya status menunggu yang bisa ditolak.');
        }

        $transfer->update(['status' => 'ditolak']);
        return redirect()->back()->with('success', 'Transfer ditolak.');
    }

    // =============================================
    // HAPUS (hanya draft)
    // =============================================
    public function destroy(StockTransfer $transfer)
    {
        if ($transfer->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya draft yang bisa dihapus.');
        }

        $transfer->items()->delete();
        $transfer->delete();
        return redirect()->back()->with('success', 'Transfer dihapus.');
    }

    // =============================================
    // DETAIL (untuk modal)
    // =============================================
    public function show(StockTransfer $transfer)
    {
        $transfer->load('items.product', 'fromWarehouse', 'toWarehouse', 'creator', 'approver');
        return response()->json($transfer);
    }
}