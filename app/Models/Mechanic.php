<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mechanic extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
        'branch_id',
        'type',
        'specialization',
        'active_jobs',
        'status',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}