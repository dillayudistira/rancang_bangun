@extends('layouts.app')
@section('title','Media Belajar')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Media Belajar</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Media Belajar</li>
        </ol>
        </div>
    </div>
    <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
@endsection
@section('content')
<style>
    #modalVideo .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #modalVideo .modal-title {
        font-weight: 600;
        margin: 0;
    }

    #modalVideo .close {
        opacity: 1;
        font-size: 28px;
        font-weight: normal;
        outline: none;
        box-shadow: none;
        border: none;
        background: transparent;
    }

    #modalVideo .modal-body {
        background: #000;
    }

    #modalVideo iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }
    #modalVideo .modal-dialog {
        max-width: 900px;
    }

    #modalVideo .modal-content {
        border-radius: 8px;
        overflow: hidden;
    }

    #modalVideo .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        background: #dc3545;
        color: #fff;
    }

    #modalVideo .modal-title {
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }

    #modalVideo .close {
        color: #fff;
        opacity: 1;
        font-size: 36px;
        font-weight: 300;
        line-height: 1;
        border: none;
        background: transparent;
        outline: none;
        box-shadow: none;
    }

    #modalVideo .modal-body {
        padding: 0 !important;
        background: #000;
    }

    #modalVideo .embed-responsive {
        margin: 0;
    }

    #modalVideo iframe {
        width: 100%;
        height: 500px;
        border: 0;
        display: block;
    }

    @media (max-width: 768px) {
        #modalVideo iframe {
            height: 260px;
        }

        #modalVideo .modal-title {
            font-size: 20px;
        }
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline mb-4">
                <div class="card-header d-flex  align-items-center">
                    <h5 class="mb-0">Data Media Belajar</h5>
                    @if(auth()->user()->level == "admin")
                    <a href="{{ route('media_belajar.create') }}" class="btn btn-primary btn-sm ms-auto">
                        <i class="fas fa-plus-square"></i> Create New
                    </a>
                    @endif
                </div>
                <div class="card-body">
                    <table id="tb_data" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width='5%'>No</th>
                                <th>Thumbnail</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th width='5%'>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>  
        </div>
    </div>    
</div>

<div class="modal fade" id="modalVideo" tabindex="-1" role="dialog" aria-labelledby="modalVideoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header bg-danger">
                <h5 class="modal-title" id="modalVideoLabel">
                    <i class="fab fa-youtube"></i> Preview Video
                </h5>
                <button type="button" class="close text-white btn-close-video" ata-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe id="iframeVideo"
                            class="embed-responsive-item"
                            src=""
                            allowfullscreen>
                    </iframe>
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
$(document).on('click', '.btn-close-video', function () {
    $('#iframeVideo').attr('src', '');
    $('#modalVideo').modal('hide');
});
function getYoutubeId(url) {
    let regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
    let match = url.match(regExp);

    if (match && match[2].length === 11) {
        return match[2];
    }

    return null;
}

$(document).on('click', '.btn-video', function () {
    let url = $(this).data('url');
    let videoId = getYoutubeId(url);

    if (videoId) {
        let embedUrl = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1';

        $('#iframeVideo').attr('src', embedUrl);
        $('#modalVideo').modal('show');
    } else {
        alert('Link YouTube tidak valid.');
    }
});

$('#modalVideo').on('hidden.bs.modal', function () {
    $('#iframeVideo').attr('src', '');
});
function hapusData(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('media_belajar.delete', ':id') }}".replace(':id', id),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "DELETE"
                },
                success: function(response) {
                    Swal.fire(
                        'Deleted!',
                        'Data berhasil dihapus.',
                        'success'
                    );
                    // Reload DataTable
                    $('#tb_data').DataTable().ajax.reload();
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
}
load_data = function(){
    $('#tb_data').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('media_belajar') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', searchable:false,orderable:false},
            { data: 'thumbanil', name: 'thumbanil' },
            { data: 'judul', name: 'judul' },
            { data: 'deskripsi', name: 'deskripsi',rderable:false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false },
        ]
    });
    
}
</script>
@endsection

