<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'category',
        'type',
        'estimation',
        'production_cost',
        'selling_price',
        'status',
    ];
}