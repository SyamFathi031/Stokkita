<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransferItem extends Model
{
    protected $fillable = [
        'transfer_id', 'product_id', 'qty', 'note',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function transfer()
    {
        return $this->belongsTo(StockTransfer::class, 'transfer_id');
    }
}