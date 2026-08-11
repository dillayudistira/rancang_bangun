@extends('layouts.app')
@section('title','Daftar Hadir Siswa')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Daftar Hadir Siswa</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Daftar Hadir Siswa</li>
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
            <form action="javascript:void(0)" id='form_data' method="POST">
            @csrf
            <div class="card card-primary card-outline mb-4">
                <div class="card-header d-flex  align-items-center">
                    <h5 class="mb-0">Daftar Hadir Siswa</h5>
                    <a href="{{ route('absen.export') }}?jadwal_id={{ $jadwal_id }}&kelas_id={{ $kelas_id }}" target='_blank' class="btn btn-success btn-sm ms-auto">
                        <i class="fas fa-file-excel"></i> Export Absen
                    </a>
                </div>
                <div class="card-body">
                    <form action=""></form>
                    <table id="tb_data" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width='5%'>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Absen Type</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no=1; @endphp
                            @foreach($siswa_kelas as $siswa)
                            @php
                                $data_absen = $absen[$siswa->id] ?? null;
                            @endphp
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>
                                    {{ $siswa->nis }}
                                    <input type="hidden" value='{{ $siswa->id }}' name='siswa_id[]'>
                                    <input type="hidden" value='{{ $jadwal_id }}' name='jadwal_id[]'>
                                </td>
                                <td>{{ $siswa->nama }}</td>
                                <td>
                                    <select name="absen_type[]" class='form-control'>
                                        <option value="hadir" {{ optional($data_absen)->absen_type == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                        <option value="izin" {{ optional($data_absen)->absen_type == 'izin' ? 'selected' : '' }}>Izin</option>
                                        <option value="sakit" {{ optional($data_absen)->absen_type == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                        <option value="alpa" {{ optional($data_absen)->absen_type == 'alpa' ? 'selected' : '' }}>Alpa</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class='form-control' placeholder='isi keterangan' value="{{ optional($data_absen)->keterangan }}" name='keterangan[]'>
                                </td>
                            </tr>
                            @php $no++; @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" id='btn-submit' class="btn btn-primary">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                </div>
            </div>  
            </form>
        </div>
    </div>    
</div>
@endsection
@section('js')
<script>
    proses_data = function(){
        let iData = new FormData(document.getElementById("form_data"));
        $.ajax({
            type    : "POST",
            url     : "{{ route('jadwal_mengajar.save_absen') }}",
            data    : iData,
            cache   : false,
            processData: false,
            contentType: false,
            beforeSend  : function (){
                $("#btn-submit").html("<i class='fa fa-spinner fa-spin'></i>  Simpan..")
                $("#btn-submit").prop("disabled",true);
            },
            success: function(result){
                console.log(result)
                if(result.status == "success"){
                    position = "bottom-left";
                    icons = result.status;
                    pesan = result.messages;
                    title = "Saved!";
                    info(title,pesan,icons,position);
                    $("#btn-submit").html("<i class='fa fa-save'></i> Simpan")
                    $("#btn-submit").prop("disabled",false);
                    setTimeout(() => {
                        window.location.href = "{{ route('jadwal_mengajar.absen') }}?jadwal_id={{ $jadwal_id }}&kelas_id={{ $kelas_id }}";
                    }, 2000);
                    
                }
            },
            error: function(e){
                console.log(e)
                $("#btn-submit").html("<i class='fa fa-save'></i> Simpan")
                $("#btn-submit").prop("disabled",false);
                error_message(e,'Proses Data Error');
            }
        })
    }

    $(function() {
        $("#form_data").submit(function(e){
            e.preventDefault();
            proses_data();
        });
    });
</script>
@endsection

