@extends('layouts.app')
@section('title','Daftar Nilai Siswa')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Daftar Nilai Siswa</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Daftar Nilai Siswa</li>
        </ol>
        </div>
    </div>
    <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
@endsection
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header d-flex  align-items-center">
                    <h5 class="mb-0">Daftar Nilai Siswa</h5>
                </div>
                <div class="card-body">
                    <table id="tb_data" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width='5%'>No</th>
                                <th>Media Belajar</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Jumlah Soal</th>
                                <th>Jumlah Dijawab</th>
                                <th>Jumlah Benar</th>
                                <th>Jumlah Salah</th>
                                <th>Nilai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>  
        </div>
    </div>    
</div>
@endsection
@section('js')
<script>
$(document).ready(function() {
    load_data();
});

load_data = function(){
    $('#tb_data').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('jadwal_mengajar.list_nilai') }}?media_belajar_id={{ $media_belajar_id }}&kelas_id={{ $kelas_id }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', searchable:false,orderable:false},
            { data: 'judul_media', name: 'judul_media' },
            { data: 'nis', name: 'nis' },
            { data: 'nama_siswa', name: 'nama_siswa' },
            { data: 'kelas', name: 'kelas' },
            { data: 'jumlah_soal', name: 'jumlah_soal' },
            { data: 'jumlah_dijawab', name: 'jumlah_dijawab' },
            { data: 'jumlah_benar', name: 'jumlah_benar' },
            { data: 'jumlah_salah', name: 'jumlah_salah' },
            { data: 'nilai', name: 'nilai' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false },
        ]
    });
    
}
</script>
@endsection

