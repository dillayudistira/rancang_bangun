@extends('layouts.app')
@section('title','Detail Jawaban Siswa')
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
            <li class="breadcrumb-item"><a href="{{ route('jadwal_mengajar.list_nilai') }}?media_belajar_id={{ $media_belajar_id }}&kelas_id={{ $siswa->kelas_id }}">Daftar Nilai Siswa</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Jawaban Siswa</li>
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

    {{-- Soal --}}
    @if($data && $data->soal->count() > 0)
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-question-circle"></i> Jawaban Siswa a.n {{ $siswa->nama }}
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="accordion" id="accordionSoal">

                            @foreach($data->soal as $index => $soal)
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
                                                <div class="list-group-item 
                                                    @if(!empty($jawaban_siswa[$soal->id]))
                                                        @if($soal->jawaban == 'a') list-group-item-success @endif
                                                        @if( $jawaban_siswa[$soal->id]->jawaban == 'a' && $jawaban_siswa[$soal->id]->jawaban != $soal->jawaban) 
                                                            list-group-item-danger 
                                                        @endif     
                                                    @else
                                                        pilihan-item pilihan
                                                    @endif 
                                                ">
                                                    <strong>A</strong>
                                                    {!! $soal->pilihan_a ?? '-' !!}
                                                </div>
                                                <div class="list-group-item 
                                                    @if(!empty($jawaban_siswa[$soal->id]))
                                                        @if($soal->jawaban == 'b') list-group-item-success @endif
                                                        @if( $jawaban_siswa[$soal->id]->jawaban == 'b' && $jawaban_siswa[$soal->id]->jawaban != $soal->jawaban) 
                                                            list-group-item-danger 
                                                        @endif     
                                                    @else
                                                        pilihan-item pilihan
                                                    @endif 
                                                ">
                                                    <strong>B</strong>
                                                    {!! $soal->pilihan_b ?? '-' !!}
                                                </div>
                                                <div class="list-group-item 
                                                    @if(!empty($jawaban_siswa[$soal->id]))
                                                        @if($soal->jawaban == 'c') list-group-item-success @endif
                                                        @if( $jawaban_siswa[$soal->id]->jawaban == 'c' && $jawaban_siswa[$soal->id]->jawaban != $soal->jawaban) 
                                                            list-group-item-danger 
                                                        @endif     
                                                    @else
                                                        pilihan-item pilihan
                                                    @endif 
                                                ">
                                                    <strong>C</strong>
                                                    {!! $soal->pilihan_c ?? '-' !!}
                                                </div>
                                                <div class="list-group-item 
                                                    @if(!empty($jawaban_siswa[$soal->id]))
                                                        @if($soal->jawaban == 'd') list-group-item-success @endif
                                                        @if( $jawaban_siswa[$soal->id]->jawaban == 'd' && $jawaban_siswa[$soal->id]->jawaban != $soal->jawaban) 
                                                            list-group-item-danger 
                                                        @endif     
                                                    @else
                                                        pilihan-item pilihan
                                                    @endif 
                                                ">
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

