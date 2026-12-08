<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengirimans';

    protected $fillable = [
        'nomor_antrean',
        'user_id',
        'sopir_id',
        'tanggal_pengiriman',
        'lokasi_jemput',
        'perkiraan_berat',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sopir()
    {
        return $this->belongsTo(Sopir::class);
    }
}
