@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Big Admin Logout Button --}}
    <div class="d-flex justify-content-end mb-4">
        <form id="big-logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
        </form>
        <button type="button" class="btn btn-danger btn-lg" onclick="document.getElementById('big-logout-form').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Logout Admin
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h2>Daftar Pengajuan Tera / Tera Ulang SPBU</h2>

    <a href="{{ route('pengajuan.admin.form') }}" class="btn btn-primary">Isi Formulir Pengajuan</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Perusahaan</th>
                <th>User</th>
                <th>Status</th>
                <th>Kelurahan</th>
                <th>Kecamatan</th>
                <th>Tanggal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengajuans as $pengajuan)
            <tr>
                <td>{{ $pengajuan->id }}</td>
                <td>{{ $pengajuan->nama_perusahaan }}</td>
                <td>{{ $pengajuan->user ? $pengajuan->user->name : 'Admin' }}</td>
                <td>{!! $pengajuan->status_badge !!}</td>
                <td>{{ $pengajuan->kelurahan }}</td>
                <td>{{ $pengajuan->kecamatan }}</td>
                <td>{{ $pengajuan->created_at->format('Y-m-d') }}</td>
                <td>
                    @if($pengajuan->status == 'pending')
                        <form action="{{ route('pengajuan.approve', $pengajuan->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm me-1" onclick="return confirm('Setujui?')">Setuju</button>
                        </form>
                        <form action="{{ route('pengajuan.reject', $pengajuan->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak?')">Tolak</button>
                        </form>
                    @else
                        <span class="badge bg-secondary">Selesai</span>
                    @endif
                    <a href="{{ route('pengajuan.detail', $pengajuan->id) }}" class="btn btn-info btn-sm ms-1">
                        Detail
                    </a>
                    <form action="{{ route('pengajuan.destroy', $pengajuan->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection

