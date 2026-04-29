<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
    'name', 
    'sku', 
    'category', 
    'location', 
    'purchase_price', 
    'selling_price', 
    'stock'
];
}