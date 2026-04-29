<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BagiHasil extends Model
{
    use HasFactory;

    protected $table = 'bagi_hasils';

    protected $fillable = [
        'mechanic_id',
        'transaction_id',
        'invoice_number',
        'service_name',
        'harga_jasa',
        'persentase',
        'bonus_lembur',
        'potongan_bahan',
        'total_bagi_hasil',
        'tanggal',
        'tanggal_bayar',
        'catatan',
        'status',        // pending | dibayar
    ];

    protected $casts = [
        'harga_jasa' => 'float',
        'persentase' => 'float',
        'bonus_lembur' => 'float',
        'potongan_bahan' => 'float',
        'total_bagi_hasil' => 'float',
        'tanggal' => 'date',
        'tanggal_bayar' => 'date',
    ];

    // ─── Relasi ──────────────────────────────────────────────

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}