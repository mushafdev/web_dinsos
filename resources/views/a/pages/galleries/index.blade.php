@extends('a.layouts.master')
@section('content')
<style>
    
    .album-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .album-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .album-thumbnail {
        height: 200px;
        object-fit: cover;
        border-radius: 0.375rem 0.375rem 0 0;
    }
    
    .image-grid img {
        height: 150px;
        object-fit: cover;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .image-grid img:hover {
        opacity: 0.8;
        transform: scale(1.05);
    }
    
    .image-item {
        position: relative;
    }
    
    .image-checkbox {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
    }
    
    .bulk-actions {
        display: none;
        position: sticky;
        top: 0;
        z-index: 1020;
    }
    
    .bulk-actions.show {
        display: block;
    }
    
    .drag-drop-zone {
        border: 2px dashed #dee2e6;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
        min-height: 200px;
    }
    
    .drag-drop-zone.dragover {
        border-color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    .loading-placeholder {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
    
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1055;
    }
    
</style>
<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Album</h3>
            <p class="text-subtitle text-muted"></p>
        </div>
    </div>
</div>
<div class="page-content"> 
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 col-lg-12">
                    <!-- Albums View -->
                    <div id="albums-view" class="p-4">

                        <!-- Actions Bar -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex gap-2">
                                <button class="btn btn-success" id="new-album" data-bs-toggle="modal" data-bs-target="#addAlbumModal">
                                    <i class="bi bi-plus-circle me-1"></i>New Album
                                </button>
                                {{-- <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-sort-down me-1"></i>Sort By
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Name A-Z</a></li>
                                        <li><a class="dropdown-item" href="#">Date Created</a></li>
                                        <li><a class="dropdown-item" href="#">Image Count</a></li>
                                    </ul>
                                </div> --}}
                            </div>
                            <div class="d-flex gap-2">
                                {{-- <div class="input-group" style="width: 300px;">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" class="form-control" placeholder="Search albums...">
                                </div>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-secondary active" onclick="setView('grid')">
                                        <i class="bi bi-grid-3x3-gap"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="setView('list')">
                                        <i class="bi bi-list"></i>
                                    </button>
                                </div> --}}
                            </div>
                        </div>

                        <!-- Albums Grid -->
                        <div id="albums-grid" class="row g-4">
                            @forelse($albums as $album)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="card album-card h-100 detail-album" data-id="{{ encrypt0($album->id) }}">
                                        <img src="{{ $album->file ? asset('images/albums/'.$album->file) : 'https://via.placeholder.com/400x200?text=No+Image' }}"
                                            class="album-thumbnail"
                                            alt="{{ $album->title }}">
                                        <div class="card-body">
                                            <h6 class="card-title mb-2">{{ $album->title }}</h6>
                                            <p class="card-text text-muted small mb-2">{{ $album->description ?? 'No description' }}</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="bi bi-images me-1"></i>
                                                    {{ $album->images_count ?? 0 }} images
                                                </small>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-primary edit-album" data-bs-toggle="modal" data-bs-target="#addAlbumModal" data-id="{{ encrypt0($album->id) }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger delete-album" data-id="{{ encrypt0($album->id) }}"><i class="bi bi-trash"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted">No albums found.</p>
                                </div>
                            @endforelse
                        </div>

                    </div>

                    <!-- Album Detail View -->
                    <div id="album-detail-view" class="p-4" style="display: none;">
                        <input type="hidden" id="album_id" name="album_id" value="">
                        <div class="page-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="mb-2"><i class="bi bi-collection-fill me-2"></i><span id="album-title">Travel Photos</span></h2>
                                    <p class="mb-0 opacity-75"><span id="album-count">24</span> images in this album</p>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{route('galleries.index')}}" class="btn btn-light" id="back-to-albums">
                                        <i class="bi bi-arrow-left me-1"></i>Back to Albums
                                    </a>

                                    <button class="btn btn-primary" id="add-images-btn">
                                        <i class="bi bi-plus-circle me-1"></i>Add Images
                                    </button>
                                    <input type="file" id="imageUpload" name="imageUpload" multiple accept="image/*" style="display: none;" onchange="handleImageUpload(event)">
                                    <button class="btn btn-outline-secondary" onclick="selectAll()">
                                        <i class="bi bi-check-all me-1"></i>Select All
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Bulk Actions Bar -->
                        <div class="bulk-actions p-3 mb-4" id="bulk-actions">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><span id="selected-count">0</span> items selected</strong>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-light btn-sm" onclick="clearSelection()">
                                        <i class="bi bi-x-circle me-1"></i>Clear
                                    </button>
                                    {{-- <button class="btn btn-warning btn-sm">
                                        <i class="bi bi-arrow-repeat me-1"></i>Move to Album
                                    </button> --}}
                                    <button class="btn btn-danger btn-sm" id="delete-selected-images">
                                        <i class="bi bi-trash me-1"></i>Delete Selected
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Actions Bar -->
                        <small class="text-info">*Gambar yang diupload Max 2Mb</small>
                        <!-- Images Grid -->
                        <div class="image-grid row g-3 mt-4" id="images-grid">
                            <!-- Images will be populated here -->
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>

    </section>
</div>

<div class="modal fade" id="addAlbumModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAlbumModalLabel">Create New Album</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formAlbum" data-store="{{ route('albums.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <input type="hidden" id="id" name="id" readonly />
                    <input type="hidden" id="param" name="param" readonly />
                    <div class="mb-3">
                        <label for="title" class="form-label">Album Name *</label>
                        <input type="text" class="form-control" name="title" id="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">Upload Images <small class="text-info">*Max file 2 MB</small></label>
                        <input type="file" class="form-control" name="file_album" id="file_album"  accept="image/*">
                    </div>
                    <div id="image-preview" class="row g-2 mt-2"></div>

                    <!-- Progress bar -->
                    <div class="progress mt-3" style="height: 20px; display:none;">
                        <div class="progress-bar" role="progressbar" style="width: 0%;">0%</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary"
                    data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Close</span>
                </button>
                <button type="button" class="btn btn-primary" id="saveAlbum"><i class="bi bi-save"></i>  Simpan</button>
            </div>
        </div>
    </div>
</div>



<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1">
    <input type="hidden" id="imageId">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imagePreviewTitle">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="previewImage" class="img-fluid mb-3" style="max-height: 500px;">
                <div class="row">
                    <div class="col-md-12">
                        <label for="imageCaption" class="form-label">Caption</label>
                        <input type="text" class="form-control" id="imageCaption" placeholder="Enter image caption">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary"
                    data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Close</span>
                </button>
                <button type="button" class="btn btn-primary" id="saveGallery"><i class="bi bi-save"></i>  Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>

$(document).ready(function(){

    let urlStoreAlbum = $("#formAlbum").data("store");

    $("#new-album").on('click', function() {
        $('#addAlbumModal').modal('show');
        $('#addAlbumModalLabel').text('Tambah Album');
        $('#formAlbum')[0].reset();
        $("#image-preview").html("");
        $("#id").val('');
        $("#file_album").prop('required', true);
        $("#param").val('add');
    });

    $("#file_album").on("change", function(){
        $("#image-preview").html("");
        let files = this.files;
        for(let i = 0; i < files.length; i++){
            let reader = new FileReader();
            reader.onload = function(e){
                $("#image-preview").append(`
                    <div class="col-4">
                        <img src="${e.target.result}" class="img-fluid rounded border">
                    </div>
                `);
            }
            reader.readAsDataURL(files[i]);
        }
    });

    $("#saveAlbum").on('click', function(e) {
        e.preventDefault();

        if($("#formAlbum").parsley().validate()){
            var param = $(this);
            var form = $('#formAlbum')[0];
            var form_data = new FormData(form);

            $.ajax({
                type: 'POST',
                data: form_data,
                contentType: false,
                processData: false,
                cache: false,
                async: true,
                url: urlStoreAlbum,
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            $(".progress").show();
                            var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                            $(".progress-bar").css("width", percentComplete + "%").text(percentComplete + "%");
                        }
                    }, false);
                    return xhr;
                },
                beforeSend: function() {
                    process(param); // fungsi loading icon
                    $(".progress").show();
                    $(".progress-bar").css("width", "0%").text("0%");
                },
                success: function(data) {
                    processDone(param,'bi bi-save',' Simpan');
                    Swal.fire({
                        title: "Success!",
                        text: data.text ?? "Album berhasil dibuat",
                        icon: "success",
                        timer: 2000
                    }).then(() => {
                        $("#addAlbumModal").modal('hide');
                        $('#formAlbum')[0].reset();
                        $("#image-preview").html("");
                        $(".progress").hide();
                        $(".progress-bar").css("width", "0%").text("0%");
                        location.reload();
                    });
                },
                error: function (reject) {
                    processDone(param,'bi bi-save',' Simpan');
                    $('#formAlbum').parsley().reset();
                    $(".progress").hide();
                    if( reject.status === 422 ) {
                        var jsonResponse = reject.responseJSON;
                        $.each(jsonResponse.errors, function(key, value) {
                            $('#'+key).parsley().addError('uniqueerror', {message: value[0], updateClass: true});
                        });
                    } else {
                        Swal.fire("Error", "There is an error", "error");
                    }
                }
            });
        } else {
            return false;
        }
    });

    $(document).on('click', '.delete-album', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Hapus Album?",
            text: "Album ini akan dihapus permanen!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "DELETE",
                    url: "/albums/" + id,
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.text,
                            timer: 1500
                        });
                        location.reload();
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.message || "Terjadi kesalahan"
                        });
                    }
                });
            }
        });
    });

    $(document).on('click', '.edit-album', function () {
        let id = $(this).data('id');
        $('#addAlbumModal').modal('show');
        $.ajax({
            type: "GET",
            url: "/albums/" + id + "/edit",
            success: function (res) {
                // Pastikan respons JSON punya struktur yang benar
                $('#addAlbumModalLabel').text('Edit Album');
                $('#param').val('edit');
                $('#id').val(res.id); // hidden input untuk edit
                $('#title').val(res.title);
                $('#description').val(res.description);

                $("#image-preview").empty();

                if (res.file) {
                    $("#image-preview").append(`
                        <div class="col-4">
                            <img src="/images/albums/${res.file}" class="img-fluid rounded border">
                        </div>
                    `);
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON?.message || "Tidak dapat memuat data album"
                });
            }
        });
    });

    $(document).on('click', '.detail-album', function (e) {
        // Cegah event jika kliknya di tombol edit/hapus
        if ($(e.target).closest('.btn').length) return;

        let albumId = $(this).data('id'); // ini masih versi terenkripsi
        let $cardBody = $(this).find('.card-body');

        let albumName = $cardBody.find('.card-title').text().trim();
        let imageCountText = $cardBody.find('small.text-muted').text().trim();
        let imageCount = parseInt(imageCountText) || 0;

        if ($('#albums-view').length) $('#albums-view').hide();
        if ($('#album-detail-view').length) $('#album-detail-view').show();
        if ($('#current-album-name').length) $('#current-album-name').text(albumName);
        if ($('#album-title').length) $('#album-title').text(albumName);
        if ($('#album-count').length) $('#album-count').text(imageCount);
        if ($('#album_id').length) $('#album_id').val(albumId);

        currentAlbum = albumName;
        // Opsional: ambil data gambar dari server untuk album ini
        $.ajax({
            url: '/albums/' + albumId + '/images', // endpoint untuk ambil gambar album
            type: 'GET',
            success: function (res) {
                populateImagesGridFromData(res.images);
            },
            error: function () {
                console.error('Gagal memuat gambar album.');
            }
        });
    });
    
    $("#add-images-btn").on('click', function() {
        $('#imageUpload').trigger('click');
    });

    $(document).on('change', '#imageUpload', function (e) {
        let files = e.target.files;
        if (files.length === 0) return;

        let formData = new FormData();
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        formData.append('album_id', $("#album_id").val()); // ID album aktif

        $.each(files, function (i, file) {
            formData.append('images[]', file);
        });

        // Buat progress bar di bawah tombol Add Images
        let progressBar = $(`
            <div class="progress w-100 mt-2" style="height: 20px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                    role="progressbar" 
                    style="width: 0%">0%</div>
            </div>
        `);
        $("#add-images-btn").after(progressBar);

        $.ajax({
            xhr: function () {
                let xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function (evt) {
                    if (evt.lengthComputable) {
                        let percentComplete = Math.round((evt.loaded / evt.total) * 100);
                        progressBar.find('.progress-bar')
                            .css('width', percentComplete + '%')
                            .text(percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            url: '/galleries/upload',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $('#add-images-btn')
                    .prop('disabled', true)
                    .html('<i class="bi bi-upload me-1"></i>Uploading...');
            },
            success: function (response) {
                $('#add-images-btn')
                    .prop('disabled', false)
                    .html('<i class="bi bi-plus-circle me-1"></i>Add Images');
                $('#imageUpload').val('');
                progressBar.remove();

                if (response.success) {
                    loadAlbumImages($("#album_id").val()); // reload gambar album
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: "Gambar berhasil diupload"
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message || "Terjadi kesalahan"
                    });
                }
            },
            error: function () {
                $('#add-images-btn')
                    .prop('disabled', false)
                    .html('<i class="bi bi-plus-circle me-1"></i>Add Images');
                progressBar.remove();
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: "Terjadi kesalahan"
                });
            }
        });
    });

    // Saat klik "Simpan" di modal
    $('#saveGallery').on('click', function () {
        let imageId = $('#imageId').val();
        let caption = $('#imageCaption').val();

        $.ajax({
            url: 'galleries/update', // route Laravel
            method: 'POST',
            data: {
                id: imageId,
                caption: caption,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                $('#saveGallery').prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Saving...');
            },
            success: function (response) {
                if (response.success) {
                    loadAlbumImages($("#album_id").val());
                    $('#imagePreviewModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
                        text: 'Data berhasil diupdate.'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        text: 'Gagal menyimpan caption.'
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan koneksi.'
                });
            },
            complete: function () {
                $('#saveGallery').prop('disabled', false).html('<i class="bi bi-save"></i> Simpan');
            }
        });
    });

    $(document).on('click', '#delete-selected-images', function () {
        let selectedIds = [];

        $('#images-grid .form-check-input:checked').each(function () {
            selectedIds.push($(this).val());
        });

        if (selectedIds.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak ada gambar dipilih',
                text: 'Silakan pilih gambar yang ingin dihapus.',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Gambar yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/albums/images/delete-selected',
                    type: 'POST',
                    data: {
                        ids: selectedIds,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Mohon tunggu',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function (res) {
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Gambar berhasil dihapus.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            loadAlbumImages($("#album_id").val()); // reload grid
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Gagal menghapus gambar.'
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan',
                            text: 'Terjadi kesalahan saat menghapus gambar.'
                        });
                    }
                });
            }
        });
    });


    function loadAlbumImages(albumId) {
        populateImagesGridFromData([], true); // tampilkan loading spinner

        $.get(`/albums/${albumId}/images`, function(response) {
            populateImagesGridFromData(response.images); // tampilkan hasil
        });
    }
   

    // Versi populate grid dari data server
    function populateImagesGridFromData(images, isLoading = false) {
        let $grid = $('#images-grid');
        $grid.empty(); // Bersihkan isi grid

        // Tampilkan loading jika sedang proses
        if (isLoading) {
            $grid.html(`
                <div class="col-12 text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted mb-0">Memuat gambar...</p>
                </div>
            `);
            return;
        }

        // Jika tidak ada gambar
        if (!images || images.length === 0) {
            $grid.html(`
                <div class="col-12 text-center py-4">
                    <p class="text-muted mb-0">Tidak ada gambar di album ini.</p>
                </div>
            `);
            return;
        }

        // Render gambar
        images.forEach(image => {
            let $col = $(`
                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                    <div class="image-item position-relative">
                        <div class="form-check image-checkbox">
                            <input class="form-check-input" type="checkbox" value="${image.id}">
                        </div>
                        <img src="${image.url}" class="w-100 rounded" alt="${image.alt}">
                    </div>
                </div>
            `);

            $col.find('.form-check-input').on('change', function () {
                toggleSelection(image.id);
            });

            $col.find('img').on('click', function () {
                previewImage(image);
            });

            $grid.append($col);
        });
    }



});


    // Global variables
    let selectedImages = new Set();
    let currentAlbum = '';

    function showAlbums() {
        document.getElementById('albums-view').style.display = 'block';
        document.getElementById('album-detail-view').style.display = 'none';
    }
    
    // Toggle image selection
    function toggleSelection(imageId) {
        const checkbox = document.querySelector(`input[value="${imageId}"]`);
        if (checkbox.checked) {
            selectedImages.add(imageId);
        } else {
            selectedImages.delete(imageId);
        }
        updateBulkActions();
    }

    // Update bulk actions visibility
    function updateBulkActions() {
        const bulkActions = document.getElementById('bulk-actions');
        const selectedCount = document.getElementById('selected-count');
        
        if (selectedImages.size > 0) {
            bulkActions.classList.add('show');
            selectedCount.textContent = selectedImages.size;
        } else {
            bulkActions.classList.remove('show');
        }
    }

    // Select all images
    function selectAll() {
        const checkboxes = document.querySelectorAll('.image-checkbox input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = true;
            selectedImages.add(parseInt(checkbox.value));
        });
        updateBulkActions();
    }

    // Clear selection
    function clearSelection() {
        const checkboxes = document.querySelectorAll('.image-checkbox input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        selectedImages.clear();
        updateBulkActions();
    }

    // Preview image
    function previewImage(image) {

        if (image) {
            $('#previewImage').attr('src', image.url); 
            $('#imageAlt').val(image.alt || '');    
            $('#imageCaption').val(image.alt || ''); 
            $('#imageId').val(image.id); 

            // Tampilkan modal Bootstrap
            new bootstrap.Modal($('#imagePreviewModal')[0]).show();
        } else {
            console.warn(`Gambar tidak ditemukan`);
        }
    }


</script>
{{-- <script src="{{asset('app/assets/pages/galleries/galleries_list.js')}}?v={{identity()['assets_version']}}"></script> --}}
@endsection