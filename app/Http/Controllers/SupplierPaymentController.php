<?php
// app/Http/Controllers/SupplierPaymentController.php
namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;

class SupplierPaymentController extends Controller
{
    // =============================================
    // CATAT PEMBAYARAN
    // =============================================
    public function pay(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'amount'       => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'method'       => 'required|string',
        ]);

        $sisa = $purchaseOrder->total - $purchaseOrder->paid_amount;

        if ($request->amount > $sisa) {
            return redirect()->back()->with('error', 'Jumlah pembayaran melebihi sisa hutang.');
        }

        // Catat pembayaran
        SupplierPayment::create([
            'purchase_order_id' => $purchaseOrder->id,
            'amount'            => $request->amount,
            'payment_date'      => $request->payment_date,
            'method'            => $request->input('method'),
            'reference'         => $request->reference,
            'note'              => $request->note,
            'created_by'        => auth()->id(),
        ]);

        // Update paid_amount & payment_status
        $newPaid = $purchaseOrder->paid_amount + $request->amount;
        $status  = $newPaid >= $purchaseOrder->total ? 'lunas' : 'sebagian';

        $purchaseOrder->update([
            'paid_amount'    => $newPaid,
            'payment_status' => $status,
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    // =============================================
    // DETAIL HUTANG (JSON untuk modal)
    // =============================================
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'payments.creator']);
        return response()->json($purchaseOrder);
    }

    // =============================================
    // SET JATUH TEMPO
    // =============================================
    public function setDueDate(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate(['due_date' => 'required|date']);
        $purchaseOrder->update(['due_date' => $request->due_date]);
        return redirect()->back()->with('success', 'Jatuh tempo berhasil diset.');
    }
}