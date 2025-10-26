@extends('a.layouts.master')
@section('content')

<link rel="stylesheet" href="{{ asset('app/assets/extensions/summernote/summernote-lite.css') }}">
<script src="{{ asset('app/assets/extensions/summernote/summernote-lite.js') }}"></script>

<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>{{ $title }}</h3>
            <p class="text-subtitle text-muted"></p>
        </div>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <form name="form" id="form"
              data-update="{{ route('talents.update', encrypt0($data->id)) }}"
              data-index="{{ route('talents.index') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-12 col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="d-flex justify-content-center align-items-center flex-column">
                                        <div>
                                            <img src="{{ $data->file_gambar ? asset('images/talent/thumb/' . $data->file_gambar) : asset('app/assets/compiled/jpg/2.jpg') }}"
                                                 id="image-show" alt="Avatar" class="img-fluid rounded">
                                            <input type="file" class="form-control mt-2" id="talent_file_gambar" name="file_gambar" accept="image/*">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-9">
                                    <div class="form-group">
                                        <label for="nama" class="form-label">Nama<span class="text-danger ms-0">*</span></label>
                                        <input type="text" name="nama" id="nama" class="form-control" value="{{ $data->nama }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="jurusan_id" class="form-label">Jurusan<span class="text-danger ms-0">*</span></label>
                                        <select name="jurusan_id" id="jurusan_id" class="form-select" required>
                                            <option value="">Pilih Jurusan</option>
                                            @foreach ($jurusans as $jurusan)
                                                <option value="{{ $jurusan->id }}" {{ $jurusan->id == $data->jurusan_id ? 'selected' : '' }}>{{ $jurusan->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="deskripsi" class="form-label">Deskripsi<span class="text-danger ms-0">*</span></label>
                                        <textarea name="deskripsi" id="deskripsi" class="form-control summernote" required>{!! $data->deskripsi !!}</textarea>
                                    </div>
                                </div>
                            </div>

                            <h5>Portofolio</h5>
                            <div id="portofolio-container">
                                @foreach ($portofolios as $index => $p)
                                <div class="card mb-3 portofolio-item">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Judul Portofolio</label>
                                            <input type="text" name="portofolios[{{ $index }}][judul]" class="form-control" value="{{ $p->judul }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Tanggal</label>
                                            <input type="date" name="portofolios[{{ $index }}][tgl]" class="form-control" value="{{ $p->tgl }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Link</label>
                                            <input type="text" name="portofolios[{{ $index }}][link]" class="form-control" value="{{ $p->link }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Gambar</label>
                                            <input type="file" name="portofolios[{{ $index }}][file_gambar]" class="form-control" accept="image/*">
                                            @if ($p->file_gambar)
                                                <small class="text-muted">
                                                    File saat ini: 
                                                    <a href="{{ asset('images/talent/portofolio/original/' . $p->file_gambar) }}" target="_blank">
                                                        {{ $p->file_gambar }}
                                                    </a>
                                                </small>
                                            @endif

                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Deskripsi</label>
                                            <textarea name="portofolios[{{ $index }}][deskripsi]" class="form-control" rows="2">{{ $p->deskripsi }}</textarea>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-danger remove-portofolio">Hapus</button>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-outline-primary mb-3" id="add-portofolio">+ Tambah Portofolio</button>

                            <div class="text-end">
                                <a href="{{ route('talents.index') }}" class="btn icon icon-left btn-light"><i class="bi bi-arrow-left-square"></i> Kembali</a>
                                <button type="button" id="update" class="btn icon icon-left btn-primary"><i class="bi bi-save"></i> Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>
<div id="portofolio" data-count='{{ count($portofolios ?? []) }}'></div>

<script src="{{ asset('app/assets/pages/talents/talents.js') }}?v={{ identity()['assets_version'] }}"></script>
@endsection
