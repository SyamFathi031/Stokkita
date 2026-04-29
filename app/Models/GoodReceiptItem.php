<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodReceiptItem extends Model
{
    protected $fillable = [
        'good_receipt_id', 'product_id',
        'qty_ordered', 'qty_received', 'note',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function goodReceipt()
    {
        return $this->belongsTo(GoodReceipt::class);
    }
}