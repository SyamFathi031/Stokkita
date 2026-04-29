<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'subtotal',
        'discount',
        'total',
        'paid_amount',
        'change_amount',
        'payment_method',
        'cashier',
        'notes',
    ];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}