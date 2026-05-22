<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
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

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger'
        ];
        
        $label = ucfirst(str_replace('_', ' ', $this->status));
        
        return '<span class="badge bg-' . $badges[$this->status] . '">' . $label . '</span>';
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

