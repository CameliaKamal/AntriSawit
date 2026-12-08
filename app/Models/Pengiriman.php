<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
<<<<<<< HEAD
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
=======
    protected $fillable = [
        'nomor_antrean',
        'nama_sopir',
        'no_polisi',
        'jenis_kendaraan',
        'perkiraan_berat',
        'status',
    ];
}
>>>>>>> 6a97e5763fcb021da81a9dedc55ed3a89c234e6f
