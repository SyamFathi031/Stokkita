<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransfer extends Model
{
    protected $fillable = [
        'number', 'date', 'from_warehouse_id', 'to_warehouse_id',
        'note', 'status', 'created_by', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'date'        => 'date',
        'approved_at' => 'datetime',
    ];

    // =============================================
    // GENERATE NOMOR OTOMATIS: TRF-YYYYMMDD-XXXX
    // =============================================
    public static function generateNumber(): string
    {
        $prefix = 'TRF-' . now()->format('Ymd') . '-';
        $last   = self::where('number', 'like', $prefix . '%')
                      ->orderByDesc('number')
                      ->first();
        $seq    = $last ? ((int) substr($last->number, -4)) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function items()
    {
        return $this->hasMany(StockTransferItem::class, 'transfer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}