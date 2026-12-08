<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $fillable = [
        'nomor_antrean',
        'nama_sopir',
        'no_polisi',
        'jenis_kendaraan',
        'perkiraan_berat',
        'status',
    ];
}