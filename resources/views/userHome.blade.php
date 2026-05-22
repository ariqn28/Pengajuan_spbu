@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Halo! {{ Auth::user()->name }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    Selamat Datang di Website Pengajuan Tera / Tera Ulang SPBU
                    <br>
                    UPT Metrologi Legal Kota Bandung
                    <br>
                    <a href="/formpengajuan"class="btn btn-primary">Isi Formulir Pengajuan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
