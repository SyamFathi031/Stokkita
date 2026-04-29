<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'name',
        'code',
        'city',
        'manager',
        'branch_id',
        'is_default',
        'status'
    ];

    /**
     * Relasi ke Cabang.
     * Satu Gudang berada di bawah satu Cabang.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Relasi ke Rak (BARU).
     * Satu Gudang bisa memiliki banyak Rak penyimpanan.
     */
    public function racks()
    {
        return $this->hasMany(Rack::class);
    }
}