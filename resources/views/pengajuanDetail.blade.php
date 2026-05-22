@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Detail Pengajuan</div>

                <div class="card-body">
                    
                    <div class="row">
                        <div class="col-md-2"> Nama Perusahaan</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->nama_perusahaan }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Nama Pemilik</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->nama_pemilik }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Nomor Hp</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->no_hp }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Alamat</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->alamat }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Kelurahan</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->kelurahan }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Kecamatan</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->kecamatan }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Jenis UTTP</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->jenis_uttp }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Kapasitas</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->kapasitas }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Jumlah Unit</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->jumlah_unit }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Jenis Pengukuran</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9"> {{ $pengajuan->jenis_pengukuran }}</div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Surat Pengajuan</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9">
                            @if($pengajuan->img_sp)
                                <?php $pdfUrl = asset('storage/' . $pengajuan->img_sp); ?>
                                <a href="{{ $pdfUrl }}" target="_blank">Lihat PDF</a>
                                <!-- Debugging: -->
                                <script>console.log("PDF URL: <?php echo $pdfUrl; ?>");</script>
                            @else
                                No PDF
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2"> Surat Izin Usaha</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9">
                            @if($pengajuan->img_izin)
                                <img src="{{ asset('storage/' . $pengajuan->img_izin) }}" alt="Surat Izin Usaha" style="max-width: 300%; max-height: 400px;">
                            @else
                                No Image
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-2"> Foto Alat UTTP</div>
                        <div class="col-md-1">:</div>
                        <div class="col-md-9">
                            @if($pengajuan->img_alat)
                                <img src="{{ asset('storage/' . $pengajuan->img_alat) }}" alt="Foto Alat UTTP" style="max-width: 300%; max-height: 400px;">
                            @else
                                No Image
                            @endif
                        </div>
                    </div>

                </div>
            </div>
            <a href="/admin/home"class="btn btn-primary">Kembali</a>
        </div>
    </div>
</div>
@endsection
