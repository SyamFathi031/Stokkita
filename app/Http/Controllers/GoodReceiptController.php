<?php

namespace App\Http\Controllers;

use App\Models\GoodReceipt;
use App\Models\GoodReceiptItem;
use App\Models\PurchaseOrder;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GoodReceiptController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'purchase_order_id'      => 'required|exists:purchase_orders,id',
            'warehouse_id'           => 'required|exists:warehouses,id',
            'received_date'          => 'required|date',
            'items'                  => 'required|array|min:1',
            'items.*.product_id'     => 'required|exists:products,id',
            'items.*.qty_received'   => 'required|integer|min:1',
        ]);

        $po = PurchaseOrder::with('items')->findOrFail($request->purchase_order_id);

        if (!in_array($po->status, ['disetujui', 'sebagian'])) {
            return redirect()->back()->with('error', 'Hanya PO berstatus Disetujui atau Sebagian yang bisa diterima.');
        }

        DB::transaction(function () use ($request, $po) {

            $count    = GoodReceipt::whereYear('created_at', now()->year)
                            ->whereMonth('created_at', now()->month)
                            ->count() + 1;
            $grNumber = 'GR-' . now()->format('Ym') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $gr = GoodReceipt::create([
                'gr_number'         => $grNumber,
                'purchase_order_id' => $po->id,
                'warehouse_id'      => $request->warehouse_id,
                'received_date'     => $request->received_date,
                'received_by'       => Auth::user()->name ?? 'Administrator',
                'notes'             => $request->notes,
            ]);

            foreach ($request->items as $item) {
                if (empty($item['qty_received']) || $item['qty_received'] < 1) continue;

                $poItem = $po->items->where('product_id', $item['product_id'])->first();

                GoodReceiptItem::create([
                    'good_receipt_id' => $gr->id,
                    'product_id'      => $item['product_id'],
                    'qty_ordered'     => $poItem->qty ?? 0,
                    'qty_received'    => $item['qty_received'],
                    'note'            => $item['note'] ?? null,
                ]);

                if ($poItem) {
                    $poItem->increment('qty_received', $item['qty_received']);
                }

                $product     = Product::findOrFail($item['product_id']);
                $stockBefore = $product->stock;
                $product->increment('stock', $item['qty_received']);

                StockMovement::create([
                    'product_id'   => $product->id,
                    'type'         => 'masuk',
                    'qty'          => $item['qty_received'],
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockBefore + $item['qty_received'],
                    'note'         => "Penerimaan dari PO {$po->po_number} ({$gr->gr_number})",
                ]);
            }

            // Refresh po items setelah increment
            $po->load('items');
            $allReceived = $po->items->every(fn($i) => $i->qty_received >= $i->qty);
            $po->update(['status' => $allReceived ? 'selesai' : 'sebagian']);
        });

        return redirect()->back()->with('success', 'Penerimaan barang berhasil dicatat. Stok otomatis diperbarui.');
    }

    public function show($id)
    {
        $gr = GoodReceipt::with([
            'purchaseOrder.supplier',
            'warehouse',
            'items.product',
        ])->findOrFail($id);

        return response()->json($gr);
    }
}