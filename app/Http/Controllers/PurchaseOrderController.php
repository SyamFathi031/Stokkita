<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseOrderController extends Controller
{
    // =============================================
    // SIMPAN PO BARU
    // =============================================
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'      => 'required|exists:suppliers,id',
            'order_date'       => 'required|date',
            'products'         => 'required|array|min:1',
            'products.*.id'    => 'required|exists:products,id',
            'products.*.qty'   => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        $count    = PurchaseOrder::whereYear('created_at', now()->year)
                        ->whereMonth('created_at', now()->month)
                        ->count() + 1;
        $poNumber = 'PO-' . now()->format('Ym') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $total = 0;
        foreach ($request->products as $item) {
            $total += $item['qty'] * $item['price'];
        }

        $po = PurchaseOrder::create([
            'po_number'        => $poNumber,
            'supplier_id'      => $request->supplier_id,
            'order_date'       => $request->order_date,
            'estimated_arrive' => $request->estimated_arrive,
            'notes'            => $request->notes,
            'total'            => $total,
            'status'           => 'draft',
            'created_by'       => Auth::user()->name ?? 'Administrator',
        ]);

        foreach ($request->products as $item) {
            PurchaseOrderItem::create([
                'purchase_order_id' => $po->id,
                'product_id'        => $item['id'],
                'qty'               => $item['qty'],
                'qty_received'      => 0,
                'price'             => $item['price'],
                'subtotal'          => $item['qty'] * $item['price'],
            ]);
        }

        return redirect()->back()->with('success', 'Purchase Order ' . $poNumber . ' berhasil dibuat.');
    }

    // =============================================
    // UPDATE / EDIT PO (hanya status draft)
    // =============================================
    public function update(Request $request, $id)
    {
        $po = PurchaseOrder::findOrFail($id);

        if ($po->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya PO berstatus Draft yang bisa diedit.');
        }

        $request->validate([
            'supplier_id'      => 'required|exists:suppliers,id',
            'order_date'       => 'required|date',
            'products'         => 'required|array|min:1',
            'products.*.id'    => 'required|exists:products,id',
            'products.*.qty'   => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        $total = 0;
        foreach ($request->products as $item) {
            $total += $item['qty'] * $item['price'];
        }

        $po->update([
            'supplier_id'      => $request->supplier_id,
            'order_date'       => $request->order_date,
            'estimated_arrive' => $request->estimated_arrive,
            'notes'            => $request->notes,
            'total'            => $total,
        ]);

        $po->items()->delete();
        foreach ($request->products as $item) {
            PurchaseOrderItem::create([
                'purchase_order_id' => $po->id,
                'product_id'        => $item['id'],
                'qty'               => $item['qty'],
                'qty_received'      => 0,
                'price'             => $item['price'],
                'subtotal'          => $item['qty'] * $item['price'],
            ]);
        }

        return redirect()->back()->with('success', 'Purchase Order berhasil diupdate.');
    }

    // =============================================
    // APPROVE PO (draft → disetujui)
    // =============================================
    public function approve($id)
    {
        $po = PurchaseOrder::findOrFail($id);

        if ($po->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya PO Draft yang bisa disetujui.');
        }

        $po->update(['status' => 'disetujui']);
        return redirect()->back()->with('success', 'PO berhasil disetujui.');
    }

    // =============================================
    // TANDAI SEBAGIAN DITERIMA (disetujui → sebagian)
    // =============================================
    public function sebagian($id)
    {
        $po = PurchaseOrder::findOrFail($id);

        if ($po->status !== 'disetujui') {
            return redirect()->back()->with('error', 'Hanya PO Disetujui yang bisa ditandai sebagian.');
        }

        $po->update(['status' => 'sebagian']);
        return redirect()->back()->with('success', 'PO ditandai sebagian diterima.');
    }

    // =============================================
    // TANDAI SELESAI (disetujui/sebagian → selesai)
    // =============================================
    public function selesai($id)
    {
        $po = PurchaseOrder::findOrFail($id);

        if (!in_array($po->status, ['disetujui', 'sebagian'])) {
            return redirect()->back()->with('error', 'Status tidak valid untuk diselesaikan.');
        }

        $po->update(['status' => 'selesai']);
        return redirect()->back()->with('success', 'PO berhasil diselesaikan.');
    }

    // =============================================
    // BATALKAN PO (draft/disetujui → dibatalkan)
    // =============================================
    public function cancel($id)
    {
        $po = PurchaseOrder::findOrFail($id);

        if (!in_array($po->status, ['draft', 'disetujui'])) {
            return redirect()->back()->with('error', 'PO tidak bisa dibatalkan.');
        }

        $po->update(['status' => 'dibatalkan']);
        return redirect()->back()->with('success', 'PO berhasil dibatalkan.');
    }

    // =============================================
    // HAPUS PO (draft / dibatalkan)
    // =============================================
    public function destroy($id)
    {
        $po = PurchaseOrder::findOrFail($id);

        if (!in_array($po->status, ['draft', 'dibatalkan'])) {
            return redirect()->back()->with('error', 'Hanya PO Draft atau Dibatalkan yang bisa dihapus.');
        }

        $po->items()->delete();
        $po->delete();
        return redirect()->back()->with('success', 'PO berhasil dihapus.');
    }
}