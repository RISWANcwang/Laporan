<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataKesehatan extends Model
{
    protected $fillable = [
        'nama_penyakit',
        'jumlah_kasus',
        'tahun',
        'kecamatan'
    ];
}
