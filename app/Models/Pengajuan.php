<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'nama_pemilik',
        'no_hp',
        'alamat',
        'kecamatan',
        'kelurahan',
        'jenis_uttp',
        'kapasitas',
        'jumlah_unit',
        'jenis_pengukuran',
        'img_sp',
        'img_izin',
        'img_alat',
    ];

    use HasFactory;
}
