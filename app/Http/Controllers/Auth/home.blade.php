@extends('layouts.app') {{-- Asumsi Anda memiliki layout bernama 'app' --}}

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard Pengguna') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('Anda berhasil login sebagai Pengguna!') }}
                    <p>Silakan <a href="{{ route('pengajuan.form') }}">ajukan permohonan</a> baru.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection