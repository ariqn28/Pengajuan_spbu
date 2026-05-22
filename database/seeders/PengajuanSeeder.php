<?php

namespace Database\Seeders;

use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PengajuanSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();

        $samplePengajuan = [
            [
                'user_id' => $users->where('role', 0)->first()?->id,
                'nama_perusahaan' => 'PT SPBU Test 1',
                'nama_pemilik' => 'Test User',
                'no_hp' => '08123456789',
                'alamat' => 'Jl Test 1 No 1',
                'kecamatan' => 'Test Kecamatan',
                'kelurahan' => 'Test Kelurahan',
                'jenis_uttp' => 'SPBU',
                'kapasitas' => '1000L',
                'jumlah_unit' => '1',
                'jenis_pengukuran' => 'Volume',
                'img_sp' => 'pengajuan/sp/sample-sp.jpg',
                'img_izin' => 'pengajuan/izin/sample-izin.jpg',
                'img_alat' => 'pengajuan/alat/sample-alat.jpg',
                'status' => 'pending'
            ],
            [
                'user_id' => $users->where('role', 0)->skip(1)->first()?->id,
                'nama_perusahaan' => 'PT SPBU Test 2',
                'nama_pemilik' => 'Test User 2',
                'no_hp' => '08987654321',
                'alamat' => 'Jl Test 2 No 2',
                'kecamatan' => 'Test Kec 2',
                'kelurahan' => 'Test Kel 2',
                'jenis_uttp' => 'SPBU',
                'kapasitas' => '2000L',
                'jumlah_unit' => '2',
                'jenis_pengukuran' => 'Volume',
                'img_sp' => 'pengajuan/sp/sample-sp2.jpg',
                'img_izin' => 'pengajuan/izin/sample-izin2.jpg',
                'img_alat' => 'pengajuan/alat/sample-alat2.jpg',
                'status' => 'approved'
            ],
        ];

        foreach ($samplePengajuan as $data) {
            Pengajuan::create($data);
        }
    }
}

