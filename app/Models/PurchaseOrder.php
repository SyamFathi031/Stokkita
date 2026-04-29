<?php

// app/Models/PurchaseOrder.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_number', 'supplier_id', 'order_date', 'estimated_arrive',
        'notes', 'total', 'paid_amount', 'due_date', 'payment_status',
        'status', 'created_by',
    ];

    protected $casts = [
        'order_date'       => 'date',
        'estimated_arrive' => 'date',
        'due_date'         => 'date',
        'total'            => 'decimal:2',
        'paid_amount'      => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public function goodReceipts()
    {
        return $this->hasMany(GoodReceipt::class);
    }

    // Fallback: jika paid_amount null di kolom, hitung dari relasi payments
    public function getPaidAmountAttribute($value): float
    {
        if (!is_null($value)) {
            return (float) $value;
        }

        // Hindari infinite loop: gunakan relasi langsung tanpa accessor
        return (float) $this->payments()->sum('amount');
    }

    // Hitung sisa hutang
    public function getSisaAttribute(): float
    {
        return max(0, (float) $this->getRawOriginal('total') - $this->getPaidAmountAttribute($this->getRawOriginal('paid_amount')));
    }

    // Generate nomor PO otomatis: PO-202602-0001
    public static function generateNumber(): string
    {
        $period = now()->format('Ym');
        $prefix = "PO-{$period}-";
        $count  = self::where('po_number', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}