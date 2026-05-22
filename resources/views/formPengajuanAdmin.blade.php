@extends('layouts.app')

@section('content')
<div class="container">

{{-- Admin Dropdown Logout --}}
<div class="d-flex justify-content-end mb-3">
  <div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
      {{ Auth::user()->name ?? 'Admin' }} <i class="fas fa-caret-down ms-1"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><a class="dropdown-item" href="{{ route('logout') }}" 
             onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
      </a></li>
    </ul>
    <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
      @csrf
    </form>
  </div>
</div>

    <div class="row mb-3">
        <h2>Form Pengajuan Tera / Tera Ulang SPBU</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('pengajuanadmin.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label for="nama_perusahaan">Nama Perusahaan :</label>
            <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan') }}">
        </div>

        <div class="form-group mb-3">
            <label for="nama_pemilik">Nama Pemilik :</label>
            <input type="text" name="nama_pemilik" class="form-control" value="{{ old('nama_pemilik') }}">
        </div>
        
        <div class="form-group mb-3">
            <label for="no_hp">Nomor HP :</label>
            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
        </div>

        <div class="form-group mb-3">
            <label for="alamat">Alamat :</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
        </div>

        <div class="form-group mb-3">
            <label for="kelurahan">Kelurahan :</label>
            <input type="text" name="kelurahan" class="form-control" value="{{ old('kelurahan') }}">
        </div>

        <div class="form-group mb-3">
            <label for="kecamatan">Kecamatan :</label>
            <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan') }}">
        </div>

        <div class="form-group mb-3">
            <label for="jenis_uttp">Jenis UTTP :</label>
            <input type="text" name="jenis_uttp" class="form-control" value="{{ old('jenis_uttp') }}">
        </div>

        <div class="form-group mb-3">
            <label for="kapasitas">Kapasitas (liter) :</label>
            <input type="text" name="kapasitas" class="form-control" value="{{ old('kapasitas') }}">
        </div>

        <div class="form-group mb-3">
            <label for="jumlah_unit">Jumlah Unit :</label>
            <input type="text" name="jumlah_unit" class="form-control" value="{{ old('jumlah_unit') }}">
        </div>

        <div class="form-group mb-3">
            <label for="jenis_pengukuran">Jenis Pengukuran :</label>
            <select class="form-select @error('jenis_pengukuran') is-invalid @enderror" id="jenis_pengukuran" name="jenis_pengukuran">
                <option value="Tera" {{ old('jenis_pengukuran') == 'Tera' ? 'selected' : '' }}>Tera</option>
                <option value="Tera Ulang" {{ old('jenis_pengukuran') == 'Tera Ulang' ? 'selected' : '' }}>Tera Ulang</option>
            </select>
        </div>

<div class="form-group mb-3">
            <label for="img_sp">Upload Surat Pengajuan (.jpg/.jpeg/.png)</label>
            <input type="file" name="img_sp" accept="image/*" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label for="img_izin">Upload Surat Izin Usaha (.jpg/.jpeg/.png)</label>
            <input type="file" name="img_izin" accept="image/*" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label for="img_alat">Upload Foto Alat UTTP (.jpg/.jpeg/.png)</label>
            <input type="file" name="img_alat" accept="image/*" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection
