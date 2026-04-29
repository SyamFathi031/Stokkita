<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    // ─── SIMPAN TRANSAKSI ───────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.item_type' => 'required|in:product,service',
            'items.*.item_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            // Generate nomor invoice
            $count = Transaction::whereDate('created_at', today())->count() + 1;
            $invoice = 'INV-' . now()->format('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $subtotal = 0;
            $itemsToSave = [];

            foreach ($request->items as $item) {
                $name = $item['item_name'] ?? '-';
                $sku = $item['item_sku'] ?? null;
                $price = floatval($item['price']);
                $qty = intval($item['qty']);
                $itemSub = $price * $qty;
                $subtotal += $itemSub;

                $itemsToSave[] = [
                    'item_type' => $item['item_type'],
                    'item_id' => $item['item_id'],
                    'item_name' => $name,
                    'item_sku' => $sku,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $itemSub,
                ];

                // Kurangi stok jika produk
                if ($item['item_type'] === 'product') {
                    $product = Product::find($item['item_id']);
                    if ($product) {
                        $before = $product->stock;
                        $product->decrement('stock', $qty);
                        StockMovement::create([
                            'product_id' => $product->id,
                            'type' => 'keluar',
                            'qty' => $qty,
                            'stock_before' => $before,
                            'stock_after' => $before - $qty,
                            'note' => "Penjualan kasir ({$invoice})",
                        ]);
                    }
                }
            }

            $discount = floatval($request->discount ?? 0);
            $total = $subtotal - $discount;
            $paid = floatval($request->paid_amount);
            $change = $paid - $total;

            $trx = Transaction::create([
                'invoice_number' => $invoice,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'paid_amount' => $paid,
                'change_amount' => max(0, $change),
                'payment_method' => $request->payment_method ?? 'tunai',
                'cashier' => Auth::user()->name ?? 'Kasir',
                'notes' => $request->notes,
            ]);

            foreach ($itemsToSave as $it) {
                $trx->items()->create($it);
            }

            session(['last_invoice' => $trx->invoice_number]);
        });

        return redirect()->back()->with('success', 'Transaksi berhasil disimpan!');
    }

    // ─── DETAIL TRANSAKSI (JSON) ─────────────────────────────
    public function show($id)
    {
        $trx = Transaction::with('items')->findOrFail($id);
        return response()->json($trx);
    }

    // ─── CETAK INVOICE ───────────────────────────────────────
    public function print($id)
    {
        $trx = Transaction::with('items')->findOrFail($id);
        return view('print_invoice', compact('trx'));
    }
}