<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::all();
        return view('adminHome', ['pengajuans' => $pengajuans]);
    }

    public function form()
    {
        return view('formPengajuan');
    }

    public function formAdmin()
    {
        return view('formPengajuanAdmin');
    }

    public function create()
    {
        return view('pengajuan.create');
    }

    public function getById($pengajuan_id,)
    {
        try {
            $pengajuan = Pengajuan::findOrFail($pengajuan_id);

            return view('pengajuanDetail', ['pengajuan' => $pengajuan]);
        } catch (ModelNotFoundException $exception) {
            // If kartu with the given ID is not found, handle the error
            return back()->with('error', 'Kartu not found!');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kelurahan' => 'required|string|max:255',
            'jenis_uttp' => 'required|string|max:255',
            'kapasitas' => 'required|string|max:255',
            'jumlah_unit' => 'required|string|max:255',
            'jenis_pengukuran' => 'required|string|in:Tera,Tera Ulang',
            'img_sp' => 'required|file|mimes:pdf|max:2048', // Allow only PDF files
            'img_izin' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Allow only image files
            'img_alat' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Allow only image files
        ]);

        // Handle file uploads
        $imgSpPath = $request->file('img_sp')->storeAs('pdfs', 'sp_' . time() . '.' . $request->file('img_sp')->getClientOriginalExtension(), 'public');
        $imgIzinPath = $request->file('img_izin')->storeAs('images', 'izin_' . time() . '.' . $request->file('img_izin')->getClientOriginalExtension(), 'public');
        $imgAlatPath = $request->file('img_alat')->storeAs('images', 'alat_' . time() . '.' . $request->file('img_alat')->getClientOriginalExtension(), 'public');

        // Create record in the database
        Pengajuan::create([
            'nama_perusahaan' => $request->input('nama_perusahaan'),
            'nama_pemilik' => $request->input('nama_pemilik'),
            'no_hp' => $request->input('no_hp'),
            'alamat' => $request->input('alamat'),
            'kecamatan' => $request->input('kecamatan'),
            'kelurahan' => $request->input('kelurahan'),
            'jenis_uttp' => $request->input('jenis_uttp'),
            'kapasitas' => $request->input('kapasitas'),
            'jumlah_unit' => $request->input('jumlah_unit'),
            'jenis_pengukuran' => $request->input('jenis_pengukuran'),
            'img_sp' => $imgSpPath,
            'img_izin' => $imgIzinPath,
            'img_alat' => $imgAlatPath,
        ]);

        // Redirect or do something else after the form submission
        return redirect()->route('user')->with('success', 'Data Berhasil Disimpan!');
    }
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kelurahan' => 'required|string|max:255',
            'jenis_uttp' => 'required|string|max:255',
            'kapasitas' => 'required|string|max:255',
            'jumlah_unit' => 'required|string|max:255',
            'jenis_pengukuran' => 'required|string|in:Tera,Tera Ulang',
            'img_sp' => 'required|file|mimes:pdf|max:2048', // Allow only PDF files
            'img_izin' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Allow only image files
            'img_alat' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Allow only image files
        ]);

        // Handle file uploads
        $imgSpPath = $request->file('img_sp')->storeAs('pdfs', 'sp_' . time() . '.' . $request->file('img_sp')->getClientOriginalExtension(), 'public');
        $imgIzinPath = $request->file('img_izin')->storeAs('images', 'izin_' . time() . '.' . $request->file('img_izin')->getClientOriginalExtension(), 'public');
        $imgAlatPath = $request->file('img_alat')->storeAs('images', 'alat_' . time() . '.' . $request->file('img_alat')->getClientOriginalExtension(), 'public');

        // Create record in the database
        Pengajuan::create([
            'nama_perusahaan' => $request->input('nama_perusahaan'),
            'nama_pemilik' => $request->input('nama_pemilik'),
            'no_hp' => $request->input('no_hp'),
            'alamat' => $request->input('alamat'),
            'kecamatan' => $request->input('kecamatan'),
            'kelurahan' => $request->input('kelurahan'),
            'jenis_uttp' => $request->input('jenis_uttp'),
            'kapasitas' => $request->input('kapasitas'),
            'jumlah_unit' => $request->input('jumlah_unit'),
            'jenis_pengukuran' => $request->input('jenis_pengukuran'),
            'img_sp' => $imgSpPath,
            'img_izin' => $imgIzinPath,
            'img_alat' => $imgAlatPath,
        ]);

        // Redirect or do something else after the form submission
        return redirect()->route('admin')->with('success', 'Data Berhasil Disimpan!');
    }
}
