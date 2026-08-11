@extends('layouts.app')
@section('title','Mulai Mengajar')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Mulai Mengajar</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('jadwal') }}">Jadwal</a></li>
            <li class="breadcrumb-item active" aria-current="page">Mulai Mengajar</li>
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

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="mb-0">
                <i class="fas fa-play-circle text-success"></i>
                Mulai Mengajar
            </h4>
            <small class="text-muted">
                Halaman ini digunakan untuk menampilkan media belajar sesuai jadwal.
            </small>
        </div>
    </div>

    <div class="row">

        {{-- Informasi Jadwal --}}
        <div class="col-md-4">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt"></i> Informasi Jadwal
                    </h3>
                </div>

                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <th>Kelas</th>
                            <td>{{ $data->kelas?->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>
                                {{ $data->tanggal 
                                    ? \Carbon\Carbon::parse($data->tanggal)->locale('id')->translatedFormat('d F Y') 
                                    : '-' 
                                }}
                            </td>
                        </tr>
                        <tr>
                            <th>Evaluasi</th>
                            <td><a class='btn btn-outline-primary btn-sm' href="{{ route('jadwal_mengajar.list_nilai') }}?media_belajar_id={{ $data->media_belajar_id }}&kelas_id={{ $data->kelas_id }}" target="blank_"><i class='fa fa-calendar-check'></i> Jawaban Siswa</a></td>
                        </tr>
                        <tr>
                            <th>Kehadiran</th>
                            <td><a class='btn btn-outline-primary btn-sm' href="{{ route('jadwal_mengajar.absen') }}?jadwal_id={{ $data->id }}&kelas_id={{ $data->kelas_id }}" target="blank_"><i class='fa fa-calendar-check'></i> Absen Siswa</a></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Media Belajar --}}
        <div class="col-md-8">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book-open"></i>
                        {{ $data->media_belajar?->judul ?? 'Media Belajar' }}
                    </h3>
                </div>

                <div class="card-body">

                    @if($data->media_belajar)

                        {{-- Video YouTube --}}
                        @if($data->media_belajar->link_youtube)
                            @php
                                $url = $data->media_belajar->link_youtube;
                                $videoId = null;

                                if (preg_match('/[?&]v=([^&]+)/', $url, $matches)) {
                                    $videoId = $matches[1];
                                } elseif (preg_match('/youtu\.be\/([^?&]+)/', $url, $matches)) {
                                    $videoId = $matches[1];
                                } elseif (preg_match('/youtube\.com\/embed\/([^?&]+)/', $url, $matches)) {
                                    $videoId = $matches[1];
                                } elseif (preg_match('/youtube\.com\/shorts\/([^?&]+)/', $url, $matches)) {
                                    $videoId = $matches[1];
                                }
                            @endphp

                            @if($videoId)
                                <div class="ratio ratio-16x9 mb-3">
                                    <iframe 
                                        src="https://www.youtube.com/embed/{{ $videoId }}"
                                        title="Video Pembelajaran"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            @endif
                        @endif

                        {{-- Deskripsi Materi --}}
                        <div class="mb-3">
                            <h5>Deskripsi Materi</h5>
                            <div class="border rounded p-3 bg-light">
                                {!! $data->media_belajar->deskripsi ?? '-' !!}
                            </div>
                        </div>

                    @else
                        <div class="alert alert-warning">
                            Media belajar belum tersedia pada jadwal ini.
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

    {{-- Soal --}}
    @if($data->media_belajar && $data->media_belajar->soal->count() > 0)
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-question-circle"></i> Soal Latihan
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="accordion" id="accordionSoal">

                            @foreach($data->media_belajar->soal as $index => $soal)
                                <div class="card">
                                    <div class="card-header" id="heading{{ $soal->id }}">
                                        <h2 class="mb-0">
                                            <button class="btn btn-primary btn-block text-left" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $soal->id }}"
                                                aria-expanded="{{ $index == 0 ? 'true' : 'false' }}">
                                                Soal {{ $index + 1 }}
                                            </button>
                                        </h2>
                                    </div>

                                    <div id="collapse{{ $soal->id }}"
                                        class="collapse {{ $index == 0 ? 'show' : '' }}"
                                        data-bs-parent="#accordionSoal">

                                        <div class="card-body">
                                            <div class="mb-3">
                                            {!! $soal->soal ?? '-' !!}
                                            </div>
                                             <div class="list-group">
                                                <div class="list-group-item @if($soal->jawaban == 'a') list-group-item-success @endif">
                                                    <strong>A</strong>
                                                    {!! $soal->pilihan_a ?? '-' !!}
                                                </div>
                                                <div class="list-group-item @if($soal->jawaban == 'b') list-group-item-success @endif">
                                                    <strong>B</strong>
                                                    {!! $soal->pilihan_b ?? '-' !!}
                                                </div>
                                                <div class="list-group-item @if($soal->jawaban == 'c') list-group-item-success @endif">
                                                    <strong>C</strong>
                                                    {!! $soal->pilihan_c ?? '-' !!}
                                                </div>
                                                <div class="list-group-item @if($soal->jawaban == 'd') list-group-item-success @endif">
                                                    <strong>D</strong>
                                                    {!! $soal->pilihan_d ?? '-' !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endif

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

    

    proses_data = function(){
        let iData = new FormData(document.getElementById("form_data"));
        $.ajax({
            type    : "POST",
            url     : "{{ route('jadwal.save') }}",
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
                        window.location.href = "{{ route('jadwal') }}";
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

