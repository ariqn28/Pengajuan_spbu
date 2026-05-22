@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Hero Header -->
    <div class="row mb-5 text-center">
        <div class="col-12">
            <img src="{{ asset('images/Lambang_Kota_Bandung.svg') }}" alt="Logo Kota Bandung" class="img-fluid mb-3" style="max-height: 150px; max-width: 300px;">
            <h1 class="display-4 fw-bold text-primary mb-3">Dashboard Pengguna</h1>
            <p class="lead text-muted fs-4">Kelola pengajuan SPBU Anda dengan mudah di UPT Metrologi Legal Kota Bandung</p>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-5 g-4">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow h-100 text-white bg-primary rounded-4">
                <div class="card-body text-center p-4">
                    <i class="fas fa-clipboard-list fa-3x mb-3 opacity-75"></i>
                    <h3 class="fw-bold fs-1">{{ $stats['total'] ?? 0 }}</h3>
                    <p class="fs-5 mb-0">Total Pengajuan</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow h-100 text-white bg-warning rounded-4">
                <div class="card-body text-center p-4">
                    <i class="fas fa-clock fa-3x mb-3 opacity-75"></i>
                    <h3 class="fw-bold fs-1">{{ $stats['pending'] ?? 0 }}</h3>
                    <p class="fs-5 mb-0">Menunggu</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow h-100 text-white bg-success rounded-4">
                <div class="card-body text-center p-4">
                    <i class="fas fa-check-circle fa-3x mb-3 opacity-75"></i>
                    <h3 class="fw-bold fs-1">{{ $stats['approved'] ?? 0 }}</h3>
                    <p class="fs-5 mb-0">Disetujui</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow h-100 text-white bg-danger rounded-4">
                <div class="card-body text-center p-4">
                    <i class="fas fa-times-circle fa-3x mb-3 opacity-75"></i>
                    <h3 class="fw-bold fs-1">{{ $stats['rejected'] ?? 0 }}</h3>
                    <p class="fs-5 mb-0">Ditolak</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5 justify-content-center">
        <div class="col-auto">
            <a href="{{ route('pengajuan.form') }}" class="btn btn-primary btn-lg px-5 py-3 shadow-lg me-3">
                <i class="fas fa-plus-circle me-2"></i>
                Ajukan Pengajuan Baru
            </a>
            <a href="#recent" class="btn btn-outline-primary btn-lg px-5 py-3 shadow-sm">
                <i class="fas fa-list me-2"></i>
                Lihat Semua Pengajuan
            </a>
        </div>
    </div>

    <!-- Recent Pengajuan -->
    <div class="row" id="recent">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-transparent border-0 py-4">
                    <h3 class="h2 fw-bold text-dark mb-0">
                        <i class="fas fa-history me-2 text-primary"></i>
                        Pengajuan Terbaru
                    </h3>
                </div>
                <div class="card-body p-0">
                    @if (isset($pengajuans) && $pengajuans->count() > 0)
                        <div class="row g-4 p-4">
                            @foreach ($pengajuans as $pengajuan)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow-lg rounded-3 overflow-hidden transition-all">
                                        <div class="card-body p-4">
                                            @if($pengajuan->img_izin)
                                                <img src="{{ asset('storage/' . $pengajuan->img_izin) }}" class="card-img-top rounded-3 mb-3" style="height: 200px; object-fit: cover;" alt="Preview" onerror="this.style.display='none'">
                                            @endif
                                            <h5 class="card-title fw-bold">{{ Str::limit($pengajuan->nama_perusahaan, 40) }}</h5>
                                            <p class="card-text text-muted small mb-3">{{ $pengajuan->created_at->format('d M Y') }}</p>
                                            <span class="badge fs-6 px-3 py-2 fw-semibold {{ $pengajuan->status == 'approved' ? 'bg-success' : ($pengajuan->status == 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                {{ ucfirst($pengajuan->status ?? 'pending') }}
                                            </span>
                                            <div class="mt-3">
                                                <a href="{{ route('pengajuan.detail', $pengajuan->id) }}" class="btn btn-sm btn-outline-primary me-2">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-4 opacity-50"></i>
                            <h4 class="text-muted mb-3">Belum ada pengajuan</h4>
                            <p class="text-muted lead">Mulai dengan mengajukan permohonan SPBU pertama Anda!</p>
                            <a href="{{ route('pengajuan.form') }}" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-plus me-2"></i>
                                Ajukan Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome & Custom CSS -->
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
.hover-shadow-lg {
    transition: all 0.3s ease;
}
.hover-shadow-lg:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
}
.card.rounded-4 { border-radius: 24px !important; }
.transition-all { transition: all 0.3s ease; }
</style>
@endpush

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll for buttons
    document.querySelectorAll('a[href^=\"#\"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});
</script>
@endsection

