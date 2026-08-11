@extends('layouts.app')
@section('title','Update Data Jadwal')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Update Data Jadwal</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('jadwal') }}">Jadwal</a></li>
            <li class="breadcrumb-item active" aria-current="page">Update</li>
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
        <div class="col-8">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header"><div class="card-title">Update Data Jadwal</div></div>
                <!--end::Header-->
                <!--begin::Form-->
                <form action='javascript:void(0)'  id="form_data">
                    @csrf
                    @method("put")
                    <input type="hidden" value="{{ $id }}" id='id' name='id'>
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="row mb-3">
                            <label for="tanggal" class="col-sm-3 col-form-label">Tanggal <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='tanggal' value="{{ $data->tanggal }}" id='tanggal' placeholder='Tanggal'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="jam" class="col-sm-3 col-form-label">Jam <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='jam' value="{{ $data->jam }}" id='jam' placeholder='Jam'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="media_belajar_id" class="col-sm-3 col-form-label">Media Belajar<b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <select name="media_belajar_id" id="media_belajar_id" class='form-control media_belajar_id'>
                                    <option value="">Pilih Media Belajar</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="kelas_id" class="col-sm-3 col-form-label">Kelas<b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <select name="kelas_id" id="kelas_id" class='form-control kelas_id'>
                                    <option value="">Pilih Kelas</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="guru_id" class="col-sm-3 col-form-label">Guru<b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <select name="guru_id" id="guru_id" class='form-control guru_id'>
                                    <option value="">Pilih Guru</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="keterangan" class="col-sm-3 col-form-label">Keterangan</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="keterangan" name="keterangan" value="{{ $data->keterangan }}" placeholder="Keterangan" />
                            </div>
                        </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <a href="{{ route('jadwal') }}"  class="btn btn-outline-danger btn-flat btn-sm"><i class="fa fa-mail-reply"></i> Kembali</a>
                      <button type="submit" id="btn-submit" class="btn btn-primary btn-flat btn-sm float-end"><i class="fa fa-save"></i> Simpan</button>
                  </div>
                    <!--end::Footer-->
                </form>
                <!--end::Form-->
            </div>  
        </div>
    </div>    
</div>
@endsection
@section('js')
<script>
    flatpickr("#tanggal", {
        altInput: true,
        altFormat: "d F Y",
        dateFormat: "Y-m-d",
        allowInput: false,
        locale: "id",
        defaultDate: "today"
    });
    flatpickr("#jam", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });
    $('.kelas_id').select2({
        ajax: {
            url: '{{ route("kelas.list") }}',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function(q){
                        return {id: q.id, text:  q.text};
                    })
                };
            },
            cache: true
        },
        theme: 'bootstrap4',
        width: '100%',
        placeholder: "-- Pilih Kelas --",
        allowClear: true
    });
    @if(!empty($data->kelas))
        var option = new Option("{{ $data->kelas->nama }}", {{ $data->kelas->id }}, true, true);
        $(".kelas_id").append(option).trigger('change');    
    @endif

    $('.media_belajar_id').select2({
        ajax: {
            url: '{{ route("media_belajar.list") }}',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function(q){
                        return {id: q.id, text:  q.text};
                    })
                };
            },
            cache: true
        },
        theme: 'bootstrap4',
        width: '100%',
        placeholder: "-- Pilih Media Belajar --",
        allowClear: true
    });
    @if(!empty($data->media_belajar))
        var option = new Option("{{ $data->media_belajar->judul }}", {{ $data->media_belajar->id }}, true, true);
        $(".media_belajar_id").append(option).trigger('change');    
    @endif

    $('.guru_id').select2({
        ajax: {
            url: '{{ route("guru.list") }}',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function(q){
                        return {id: q.id, text:  q.text};
                    })
                };
            },
            cache: true
        },
        theme: 'bootstrap4',
        width: '100%',
        placeholder: "-- Pilih Guru --",
        allowClear: true
    });
    @if(!empty($data->guru))
        var option = new Option("{{ $data->guru->nama }}", {{ $data->guru->id }}, true, true);
        $(".guru_id").append(option).trigger('change');    
    @endif

   
    proses_data = function(){
        let iData = $("#form_data").serialize();
        var id = $("#id").val();
        $.ajax({
            type    : "POST",
            url     : "{{ route('jadwal.update', ':id') }}".replace(':id', id),
            data    : iData,
            cache   : false,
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
                    title = "Updated!";
                    info(title,pesan,icons,position);
                    $("#btn-submit").html("<i class='fa fa-save'></i> Simpan")
                    $("#btn-submit").prop("disabled",false);
                    setTimeout(() => {
                        window.location.href = "{{ route('jadwal') }}";
                    }, 2000);
                    
                }
            },
            error: function(e){
                console.log(e)
                $("#btn-submit").html("<i class='fa fa-save'></i> Simpan")
                $("#btn-submit").prop("disabled",false);
                error_message(e,'Server Error!');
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

