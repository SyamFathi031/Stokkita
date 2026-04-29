<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi melalui mass assignment.
     * Disesuaikan dengan migration yang telah kita buat.
     */
    protected $fillable = [
        'code',
        'name',
        'pic_name',
        'phone',
        'email',
        'city',
        'terms',
        'status'
    ];
}