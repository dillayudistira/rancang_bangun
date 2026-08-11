@extends('layouts.app')
@section('title','Create New Media Belajar')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Create New Media Belajar</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('media_belajar') }}">Media Belajar</a></li>
            <li class="breadcrumb-item active" aria-current="page">Create</li>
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
            <form action="#" method="POST" enctype="multipart/form-data" id="form_data">
            @csrf
            <div class="card card-primary card-outline mb-4">
                <div class="card-header">
                    <h3 class="card-title">Tambah Media Belajar</h3>
                </div>

                <div class="card-body">

                    {{-- STEP INDICATOR --}}
                    <ul class="nav nav-pills mb-4">
                        <li class="nav-item">
                            <a class="nav-link active" id="step1-tab" href="javascript:void(0)">
                                1. Informasi Media Belajar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" id="step2-tab" href="javascript:void(0)">
                                2. Video & Thumbnail
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" id="step3-tab" href="javascript:void(0)">
                                3. Soal Evaluasi
                            </a>
                        </li>
                    </ul>

                    {{-- STEP 1 --}}
                    <div class="wizard-step" id="step1">
                        <div class="mb-3">
                            <label class="form-label" for="judul">
                                Judul <b class="text-danger">*</b>
                            </label>
                            <input type="text" id="judul" name="judul" class="form-control" placeholder="Judul">
                            <small class="text-danger error-judul"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="deskripsi">Deskripsi <b class="text-danger">*</b></label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control texteditor" rows="5"
                                    placeholder="Masukkan deskripsi media belajar"></textarea>
                            <small class="text-danger error-deskripsi"></small>
                        </div>
                    </div>

                    {{-- STEP 2 --}}
                    <div class="wizard-step d-none" id="step2">
                        <div class="mb-3">
                            <label class="form-label" for="link_youtube">Link YouTube</label>
                            <input type="url" name="link_youtube" id="link_youtube" class="form-control"
                                placeholder="https://www.youtube.com/watch?v=xxxxx">
                            <small class="text-danger error-link_youtube"></small>
                        </div>
                        <div class="mb-3 d-none" id="youtubePreviewWrapper">
                            <label class="form-label">Preview Video</label>
                            <div class="embed-responsive embed-responsive-16by9">
                                <iframe id="youtubePreview"
                                        class="embed-responsive-item"
                                        src=""
                                        allowfullscreen>
                                </iframe>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="thumbnail">Thumbnail</label>
                            <input type="file" name="thumbnail" id="thumbnail" class="form-control"
                                accept="image/png, image/jpeg, image/jpg">
                            <small class="text-muted">Format: jpg, jpeg, png. Maksimal 2 MB.</small>
                            <br>
                            <small class="text-danger error-thumbnail"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Preview Thumbnail</label>
                            <br>
                            <img id="previewThumbnail" src="#" alt="Preview Thumbnail"
                                class="img-thumbnail d-none" width="200">
                        </div>
                    </div>
                    {{-- STEP 3 --}}
                    <div class="wizard-step d-none" id="step3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Soal Evaluasi</h5>
                            <button type="button" class="btn btn-primary btn-sm" id="btnTambahSoal">
                                <i class="fas fa-plus"></i> Tambah Soal
                            </button>
                        </div>

                        <div id="soalWrapper">

                            {{-- SOAL PERTAMA --}}
                            <div class="card card-outline card-primary item-soal mb-3" data-index="0">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3 class="card-title">Soal 1</h3>

                                    <button type="button" class="btn btn-danger btn-sm btnHapusSoal d-none">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <div class="card-body">

                                    <div class="mb-3">
                                        <label class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                                        <textarea name="soal[0][pertanyaan]" 
                                                id="pertanyaan_0"
                                                class="form-control summernote-soal"></textarea>
                                        <small class="text-danger error-pertanyaan-0"></small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Pilihan A <span class="text-danger">*</span></label>
                                        <textarea name="soal[0][pilihan][A]" 
                                                id="pilihan_0_A"
                                                class="form-control summernote-soal"></textarea>
                                        <small class="text-danger error-pilihan-0-A"></small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Pilihan B <span class="text-danger">*</span></label>
                                        <textarea name="soal[0][pilihan][B]" 
                                                id="pilihan_0_B"
                                                class="form-control summernote-soal"></textarea>
                                        <small class="text-danger error-pilihan-0-B"></small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Pilihan C <span class="text-danger">*</span></label>
                                        <textarea name="soal[0][pilihan][C]" 
                                                id="pilihan_0_C"
                                                class="form-control summernote-soal"></textarea>
                                        <small class="text-danger error-pilihan-0-C"></small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Pilihan D <span class="text-danger">*</span></label>
                                        <textarea name="soal[0][pilihan][D]" 
                                                id="pilihan_0_D"
                                                class="form-control summernote-soal"></textarea>
                                        <small class="text-danger error-pilihan-0-D"></small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Jawaban Benar <span class="text-danger">*</span></label>
                                        <select name="soal[0][jawaban_benar]" 
                                                id="jawaban_benar_0"
                                                class="form-control jawaban-benar">
                                            <option value="">-- Pilih Jawaban Benar --</option>
                                            <option value="a">Pilihan A</option>
                                            <option value="b">Pilihan B</option>
                                            <option value="c">Pilihan C</option>
                                            <option value="d">Pilihan D</option>
                                        </select>
                                        <small class="text-danger error-jawaban-0"></small>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary d-none" id="btnPrev">
                        <i class="fas fa-arrow-left"></i> Sebelumnya
                    </button>

                    <div class="ml-auto">
                        <button type="button" class="btn btn-primary" id="btnNext">
                            Selanjutnya <i class="fas fa-arrow-right"></i>
                        </button>

                        <button type="submit" class="btn btn-success d-none" id="btnSubmit">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </div>
            </div>
        </form>
        </div>
    </div>    
</div>
@endsection
@section('js')
<script>
    $(document).ready(function () {
        $('.texteditor').summernote({
            height: 200,
            placeholder: 'Tulis konten di sini...',
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['picture', 'link']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
        initSummernote('.summernote-soal');
    });

    let soalIndex = 1;

    function initSummernote(selector) {
        $(selector).summernote({
            height: 180,
            placeholder: 'Tulis konten di sini...',
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['picture', 'link']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    }

    function refreshNomorSoal() {
        $('.item-soal').each(function(index) {
            $(this).find('.card-title').text('Soal ' + (index + 1));
        });

        if ($('.item-soal').length > 1) {
            $('.btnHapusSoal').removeClass('d-none');
        } else {
            $('.btnHapusSoal').addClass('d-none');
        }
    }

    

    $('#btnTambahSoal').on('click', function () {
        let index = soalIndex++;

        let html = `
            <div class="card card-outline card-primary item-soal mb-3" data-index="${index}">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Soal</h3>

                    <button type="button" class="btn btn-danger btn-sm btnHapusSoal">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                        <textarea name="soal[${index}][pertanyaan]" 
                                  id="pertanyaan_${index}"
                                  class="form-control summernote-baru"></textarea>
                        <small class="text-danger error-pertanyaan-${index}"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilihan A <span class="text-danger">*</span></label>
                        <textarea name="soal[${index}][pilihan][A]" 
                                  id="pilihan_${index}_A"
                                  class="form-control summernote-baru"></textarea>
                        <small class="text-danger error-pilihan-${index}-A"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilihan B <span class="text-danger">*</span></label>
                        <textarea name="soal[${index}][pilihan][B]" 
                                  id="pilihan_${index}_B"
                                  class="form-control summernote-baru"></textarea>
                        <small class="text-danger error-pilihan-${index}-B"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilihan C <span class="text-danger">*</span></label>
                        <textarea name="soal[${index}][pilihan][C]" 
                                  id="pilihan_${index}_C"
                                  class="form-control summernote-baru"></textarea>
                        <small class="text-danger error-pilihan-${index}-C"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilihan D <span class="text-danger">*</span></label>
                        <textarea name="soal[${index}][pilihan][D]" 
                                  id="pilihan_${index}_D"
                                  class="form-control summernote-baru"></textarea>
                        <small class="text-danger error-pilihan-${index}-D"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jawaban Benar <span class="text-danger">*</span></label>
                        <select name="soal[${index}][jawaban_benar]" 
                                id="jawaban_benar_${index}"
                                class="form-control jawaban-benar">
                            <option value="">-- Pilih Jawaban Benar --</option>
                            <option value="a">Pilihan A</option>
                            <option value="b">Pilihan B</option>
                            <option value="c">Pilihan C</option>
                            <option value="d">Pilihan D</option>
                        </select>
                        <small class="text-danger error-jawaban-${index}"></small>
                    </div>

                </div>
            </div>
        `;

        $('#soalWrapper').append(html);

        initSummernote('.summernote-baru');

        $('.summernote-baru')
            .removeClass('summernote-baru')
            .addClass('summernote-soal');

        refreshNomorSoal();
    });

    $(document).on('click', '.btnHapusSoal', function () {
        let item = $(this).closest('.item-soal');

        item.find('.summernote-soal').each(function () {
            if ($(this).next('.note-editor').length) {
                $(this).summernote('destroy');
            }
        });

        item.remove();
        refreshNomorSoal();
    });

    function getYoutubeId(url) {
        let regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
        let match = url.match(regExp);

        if (match && match[2].length === 11) {
            return match[2];
        }

        return null;
    }

    $('#link_youtube').on('keyup change paste', function () {
        let url = $(this).val().trim();
        let videoId = getYoutubeId(url);

        if (videoId) {
            let embedUrl = 'https://www.youtube.com/embed/' + videoId;

            $('#youtubePreview').attr('src', embedUrl);
            $('#youtubePreviewWrapper').removeClass('d-none');
        } else {
            $('#youtubePreview').attr('src', '');
            $('#youtubePreviewWrapper').addClass('d-none');
        }
    });

    let currentStep = 1;
    const totalStep = 3;


    function showStep(step) {
        $('.wizard-step').addClass('d-none');
        $('#step' + step).removeClass('d-none');

        $('.nav-link').removeClass('active');
        for (let i = 1; i <= totalStep; i++) {
            if (i <= step) {
                $('#step' + i + '-tab').removeClass('disabled');
            } else {
                $('#step' + i + '-tab').addClass('disabled');
            }
        }
        $('#step' + step + '-tab').addClass('active');

        if (step === 1) {
            $('#btnPrev').addClass('d-none');
        } else {
            $('#btnPrev').removeClass('d-none');
        }

        if (step === totalStep) {
            $('#btnNext').addClass('d-none');
            $('#btnSubmit').removeClass('d-none');
        } else {
            $('#btnNext').removeClass('d-none');
            $('#btnSubmit').addClass('d-none');
        }
    }
    function clearError() {
        $('.text-danger').text('');
        $('.form-control').removeClass('is-invalid');
    }
    function setError(field, message) {
        $('.error-' + field).text(message);
        $('#' + field).addClass('is-invalid');
    }
    function validateStep1() {
        clearError();

        let valid = true;

        if ($('#judul').val().trim() === '') {
            setError('judul', 'Judul wajib diisi.');
            valid = false;
        }

        if ($('#deskripsi').val().trim() === '') {
            setError('deskripsi', 'Deskripsi wajib diisi.');
            valid = false;
        }

        return valid;
    }

    function validateStep1() {
        clearError();

        let valid = true;
        let judul = $('#judul').val().trim();
        let deskripsi = $('#deskripsi').val().trim();

        if (judul === '') {
            $('.error-judul').text('Judul wajib diisi.');
            $('#judul').addClass('is-invalid');
            valid = false;
        }

        if (deskripsi === '') {
            $('.error-deskripsi').text('Deskripsi wajib diisi.');
            $('#deskripsi').addClass('is-invalid');
            valid = false;
        }

        return valid;
    }
    function validateStep2() {
        clearError();

        let valid = true;
        let thumbnail = $('#thumbnail')[0].files[0];

        if ($('#link_youtube').val().trim() === '') {
            setError('link_youtube', 'Link YouTube wajib diisi.');
            valid = false;
        }

        if (!thumbnail) {
            setError('thumbnail', 'Thumbnail wajib diisi.');
            valid = false;
        } else {
            let allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            let maxSize = 2 * 1024 * 1024;

            if (!allowedTypes.includes(thumbnail.type)) {
                setError('thumbnail', 'Thumbnail harus berformat JPG, JPEG, atau PNG.');
                valid = false;
            }

            if (thumbnail.size > maxSize) {
                setError('thumbnail', 'Ukuran thumbnail maksimal 2 MB.');
                valid = false;
            }
        }

        return valid;
    }
    function isSummernoteEmpty(selector) {
        let content = $(selector).summernote('code');
        let text = $('<div>').html(content).text().trim();
        let hasImage = $('<div>').html(content).find('img').length > 0;

        return text === '' && !hasImage;
    }

    function validateStep3() {
        clearError();
        let valid = true;
        $('.item-soal').each(function () {
            let index = $(this).data('index');

            if (isSummernoteEmpty('#pertanyaan_' + index)) {
                $('.error-pertanyaan-' + index).text('Pertanyaan wajib diisi.');
                valid = false;
            }

            ['A', 'B', 'C', 'D'].forEach(function(opsi) {
                if (isSummernoteEmpty('#pilihan_' + index + '_' + opsi)) {
                    $('.error-pilihan-' + index + '-' + opsi).text('Pilihan ' + opsi + ' wajib diisi.');
                    valid = false;
                }
            });

            if ($('#jawaban_benar_' + index).val() === '') {
                $('.error-jawaban-' + index).text('Jawaban benar wajib dipilih.');
                $('#jawaban_benar_' + index).addClass('is-invalid');
                valid = false;
            }
        });

        return valid;
    }
    
    $('#btnNext').on('click', function () {
        if (currentStep === 1 && validateStep1()) {
            currentStep = 2;
            showStep(currentStep);
        } else if (currentStep === 2 && validateStep2()) {
            currentStep = 3;
            showStep(currentStep);
        }
    });

    $('#btnPrev').on('click', function () {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });
     $('#thumbnail').on('change', function () {
        let file = this.files[0];

        if (file) {
            let reader = new FileReader();

            reader.onload = function (e) {
                $('#previewThumbnail')
                    .attr('src', e.target.result)
                    .removeClass('d-none');
            };

            reader.readAsDataURL(file);
        }
    });

    proses_data = function(){
        let iData = new FormData(document.getElementById("form_data"));
        $.ajax({
            type    : "POST",
            url     : "{{ route('media_belajar.save') }}",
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
                        window.location.href = "{{ route('media_belajar') }}";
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
            if (validateStep1() && validateStep2() && validateStep3()) {
                proses_data();
            }
        });
    });
</script>
@endsection

