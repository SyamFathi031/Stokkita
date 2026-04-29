<?php
// ============================================
// app/Models/StockAdjustment.php
// ============================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    protected $fillable = [
        'number', 'date', 'warehouse_id', 'reason',
        'note', 'status', 'created_by', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'date'        => 'date',
        'approved_at' => 'datetime',
    ];

    public function warehouse()   { return $this->belongsTo(Warehouse::class); }
    public function creator()     { return $this->belongsTo(User::class, 'created_by'); }
    public function approver()    { return $this->belongsTo(User::class, 'approved_by'); }
    public function items()       { return $this->hasMany(StockAdjustmentItem::class, 'adjustment_id'); }

    // Generate nomor otomatis: ADJ-20260226-001
    public static function generateNumber(): string
    {
        $date   = now()->format('Ymd');
        $prefix = "ADJ-{$date}-";
        $last   = self::where('number', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad($last, 3, '0', STR_PAD_LEFT);
    }
}