@extends('layouts.app')

@section('content')
<div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <h2>Daftar Pengajuan Tera / Tera Ulang SPBU</h2>

        <a href="/formpengajuanadmin"class="btn btn-primary">Isi Formulir Pengajuan</a>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Perusahaan</th>
                    <th>Alamat</th>
                    <th>Kelurahan</th>
                    <th>Kecamatan</th>
                    <th>Tanggal</th>
                    <th>Detail</th>
                    <!-- Add more table headings based on your Pengajuan model fields -->
                </tr>
            </thead>
            <tbody>
                @foreach($pengajuans as $pengajuan)
                    <tr>
                        <td>{{ $pengajuan->id }}</td>
                        <td>{{ $pengajuan->nama_perusahaan }}</td>
                        <td>{{ $pengajuan->alamat }}</td>
                        <td>{{ $pengajuan->kelurahan }}</td>
                        <td>{{ $pengajuan->kecamatan }}</td>
                        <td>{{ $pengajuan->created_at->format('Y-m-d') }}</td>
                        <td><a href="/pengjuan/{{ $pengajuan->id }}" class="btn btn-info btn-sm">
                        Lihat Detail
                        </a></td>
                        <!-- Add more table data cells based on your Pengajuan model fields -->
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Include Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
