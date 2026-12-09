<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sopir extends Model
{
    protected $table = 'sopirs';

    protected $fillable = [
        'nama_sopir',
        'no_hp',
        'no_polisi',
        'jenis_kendaraan',
    ];
}
