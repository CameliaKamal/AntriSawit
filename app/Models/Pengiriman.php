<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengiriman extends Model
{
    use SoftDeletes;

    protected $table = 'pengirimans';

    protected $fillable = [
        'nomor_antrian',
        'user_id',
        'sopir_id',
        'nama_sopir',
        'no_polisi',
        'jenis_kendaraan',
        'tanggal_pengiriman',
        'lokasi_jemput',
        'perkiraan_berat',
        'berat_bermuatan',
        'berat_kosong',
        'berat_bersih',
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
