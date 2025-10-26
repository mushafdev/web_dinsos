@extends('a.layouts.master')
@section('content')
<link rel="stylesheet" href="{{asset('app/assets/extensions/summernote/summernote-lite.css')}}">
<script src="{{asset('app/assets/extensions/summernote/summernote-lite.js')}}"></script>

<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>{{$title}}</h3>
            <p class="text-subtitle text-muted"></p>
        </div>
    </div>
</div>
<div class="page-content"> 
    <section class="section">
        <form name="form" id="form"  data-store="{{route('talents.store')}}" data-index="{{route('talents.index')}}" method="POST" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="row">
            
            <div class="col-12 col-lg-12">
                <div class="card">
                    <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row mb-4">
                                        <div class="col-md-3">
                                            <div class="d-flex justify-content-center align-items-center flex-column">
                                                <div class="">
                                                    <img src="{{asset('app/assets/compiled/jpg/2.jpg')}}" id="image-show" alt="Avatar" class="img-fluid rounded">
                                                    <input type="file" class="form-control" id="talent_file_gambar" name="file_gambar" accept="image/*">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <label for="nama" class="form-label">Nama<span class="text-danger ms-0">*</span></label>
                                                <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama" value="" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="jurusan_id" class="form-label">Jurusan<span class="text-danger ms-0">*</span></label>
                                                <select name="jurusan_id" id="jurusan_id" class="form-select" required>
                                                    <option value="">Pilih Jurusan</option>
                                                    @foreach ($jurusans as $jurusan)
                                                        <option value="{{$jurusan->id}}">{{$jurusan->nama}}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="deskripsi" class="form-label">Deskripsi<span class="text-danger ms-0">*</span></label>
                                                <textarea name="deskripsi" id="deskripsi" class="form-control summernote" value="" required></textarea>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    
                                    <h5>Portofolio</h5>
                                    <div id="portofolio-container"></div>
                                    <button type="button" class="btn btn-outline-primary mb-3" id="add-portofolio">+ Tambah Portofolio</button>

                                </div>
                                <div class="col-md-12 text-end">
                                    <a href="{{route('talents.index')}}" class="btn icon icon-left btn-light"><i class="bi bi-arrow-left-square"></i> Kembali</a>
                                    <button type="button" id="save" class="btn icon icon-left btn-primary"><i class="bi bi-save"></i> Simpan</button>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </section>
</div>
<script src="{{asset('app/assets/pages/talents/talents.js')}}?v={{identity()['assets_version']}}"></script>
@endsection