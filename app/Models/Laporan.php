<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'user_id',
        'subjek',
        'isi_laporan',
        'balasan_admin',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
