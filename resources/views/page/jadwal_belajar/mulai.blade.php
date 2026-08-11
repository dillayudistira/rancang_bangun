@extends('layouts.app')
@section('title','Mulai Belaar')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Mulai Belaar</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('jadwal') }}">Jadwal</a></li>
            <li class="breadcrumb-item active" aria-current="page">Mulai Belaar</li>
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
                Mulai Belajar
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
                            <th>NIS</th>
                            <td>{{ auth()->user()->data_relasi->nis }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ auth()->user()->data_relasi->nama }}</td>
                        </tr>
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
                                            <button class="btn btn-outline-primary btn-block text-left" type="button"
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
                                                "
                                                    data-soal_id="{{ $soal->id }}"
                                                    data-media_belajar_id="{{ $data->id }}"
                                                    data-jawaban="a"
                                                    id="pilihan">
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
                                                "
                                                    data-soal_id="{{ $soal->id }}"
                                                    data-media_belajar_id="{{ $data->id }}"
                                                    data-jawaban="b"
                                                    id="pilihan">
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
                                                "
                                                    data-soal_id="{{ $soal->id }}"
                                                    data-media_belajar_id="{{ $data->id }}"
                                                    data-jawaban="c"
                                                    id="pilihan">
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
                                                "
                                                    data-soal_id="{{ $soal->id }}"
                                                    data-media_belajar_id="{{ $data->id }}"
                                                    data-jawaban="d"
                                                    id="pilihan">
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
    $(document).on('click', '.pilihan', function () {
        let soalId = $(this).data('soal_id');
        let mediaBelajarId = $(this).data('media_belajar_id');
        let jawaban = $(this).data('jawaban');
        let titleJawaban = jawaban.toUpperCase();

        Swal.fire({
            title: 'Apakah Anda yakin, memilih pilihan jawaban '+titleJawaban+' ?',
            text: "Data jawaban anda tidak bisa diubah lagi!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, jawab!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('jadwal_belajar.save_jawaban') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        _method: "POST",
                        soal_id: soalId,
                        media_belajar_id: mediaBelajarId,
                        jawaban: jawaban,
                        siswa_id: {{ auth()->user()->data_id }}
                    },
                    success: function(response) {
                        Swal.fire(
                            'Saved!',
                            'Data jawaban berhasil dsimpan.',
                            'success'
                        );
                        // Reload DataTable
                        location.reload();
                    },
                    error: function(err) {
                        console.log(err);
                        Swal.fire(
                            'Gagal!',
                            'Terjadi kesalahan saat menghapus data.',
                            'error'
                        );
                    }
                });
            }
        });
    });

    flatpickr("#tanggal", {
        altInput: true,
        altFormat: "d F Y",
        dateFormat: "Y-m-d",
        allowInput: false,
        locale: "id",
        defaultDate: "today"
    });
    

    
</script>
@endsection

