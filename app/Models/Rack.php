<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rack extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     */
    protected $table = 'racks';

    /**
     * Kolom yang dapat diisi secara massal (Mass Assignment).
     * Sesuai dengan migration di image_0531e7.png
     */
    protected $fillable = [
        'code', 
        'name', 
        'warehouse_id', 
        'category', 
        'capacity', 
        'status'
    ];

    /**
     * Relasi ke model Warehouse.
     * Satu Rak dimiliki oleh satu Gudang.
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}