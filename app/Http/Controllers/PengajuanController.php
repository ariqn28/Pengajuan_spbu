<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
public function index()
    {
        $pengajuans = Pengajuan::with('user')->latest()->paginate(10);
        return view('admin.index', compact('pengajuans'));
    }

    public function approve($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->update(['status' => 'approved']);
        return redirect()->route('admin')->with('success', 'Pengajuan disetujui.');
    }

    public function reject($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->update(['status' => 'rejected']);
        return redirect()->route('admin')->with('success', 'Pengajuan ditolak.');
    }

public function form()
    {
        return view('formPengajuan');
    }

    public function formAdmin()
    {
        return view('formPengajuanAdmin');
    }

    public function store(Request $request)
    {
        return $this->handleStore($request, 'user');
    }

    public function storeAdmin(Request $request)
    {
        return $this->handleStore($request, 'admin');
    }

    private function handleStore(Request $request, $role)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pemilik'    => 'required|string|max:255',
            'no_hp'           => 'required|string|max:20',
            'alamat'          => 'required|string',
            'kecamatan'       => 'required|string',
            'kelurahan'       => 'required|string',
            'jenis_uttp'      => 'required|string',
            'kapasitas'       => 'required|string',
            'jumlah_unit'     => 'required|string',
            'jenis_pengukuran' => 'required|string',
'img_sp'          => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'img_izin'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'img_alat'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Set user_id for user submissions
        if ($role === 'user') {
            $data['user_id'] = auth()->id();
        }

        // Proses upload file ke storage/app/public/pengajuan/...
        if ($request->hasFile('img_sp')) {
            $data['img_sp'] = $request->file('img_sp')->store('pengajuan/sp', 'public');
        }
        if ($request->hasFile('img_izin')) {
            $data['img_izin'] = $request->file('img_izin')->store('pengajuan/izin', 'public');
        }
        if ($request->hasFile('img_alat')) {
            $data['img_alat'] = $request->file('img_alat')->store('pengajuan/alat', 'public');
        }

        Pengajuan::create($data);


        $redirectRoute = ($role === 'admin') ? 'admin' : 'user';
        return redirect()->route($redirectRoute)->with('success', 'Pengajuan berhasil disimpan.');
    }

    public function getById($id)
    {
        $pengajuan = Pengajuan::with('user')->findOrFail($id);
        return view('admin.detail', compact('pengajuan'));
    }

    public function destroy($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        
        // Hapus file dari storage
        Storage::disk('public')->delete([$pengajuan->img_sp, $pengajuan->img_izin, $pengajuan->img_alat]);
        
        $pengajuan->delete();

        return redirect()->route('admin')->with('success', 'Data pengajuan berhasil dihapus.');
    }
}