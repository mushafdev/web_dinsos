@extends('a.layouts.master')
@section('content')
<link rel="stylesheet" href="{{asset('app/assets/extensions/summernote/summernote-lite.css')}}">
<script src="{{asset('app/assets/extensions/summernote/summernote-lite.js')}}"></script>

<link rel="stylesheet" href="{{asset('app/assets/extensions/input-tags/inputTags.min.css')}}">
<script src="{{asset('app/assets/extensions/input-tags/inputTags.jquery.min.js')}}"></script>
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
        <form name="form" id="form" data-store="{{route('writings.store')}}" data-index="{{route('writings.index')}}" method="POST">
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
                                                    <img src="{{asset('website/assets/images/image-blank.svg')}}" id="image-show" alt="Avatar" class="img-fluid rounded">
                                                    
                                                    <input type="file" class="form-control" id="file_gambar" name="file_gambar" accept="image/*">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <label for="judul" class="form-label">Judul<span class="text-danger ms-0">*</span></label>
                                                <input type="text" name="judul" id="judul" class="form-control" placeholder="Judul" value="" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="kategories" class="form-label" >Kategori<span class="text-danger ms-0">*</span></label>
                                                <select name="kategories[]" id="kategories" multiple class="form-control select2"  required>
                                                    <option value="">Pilih</option>
                                                    @foreach ($kategories as $dt)
                                                        <option value="{{encrypt0($dt->id)}}">{{$dt->kategori}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="status" class="form-label" >Status<span class="text-danger ms-0">*</span></label>
                                                <select name="status" id="status" class="form-control"  required>
                                                    @foreach ($status as $k =>$v )
                                                        <option value="{{$k}}">{{$v}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="published_at" class="form-label">Waktu Publish<span class="text-danger ms-0">*</span></label>
                                                <input type="datetime-local" name="published_at" id="published_at" class="form-control" placeholder="" value="{{date('Y-m-d H:i:s')}}" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="tag" class="form-label">Tag<span class="text-danger ms-0">*</span></label>
                                                <input type="text" name="tag" id="tag" class="form-control" placeholder="" value="" required>
                                            </div>
                                        </div>
                                    </div>
                                    

                                    <div class="form-group">
                                        <label for="content" class="form-label">Konten<span class="text-danger ms-0">*</span></label>
                                        <textarea name="content" id="content" class="form-control summernote" value="" required></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12 text-end">
                                    <a href="{{route('writings.index')}}" class="btn icon icon-left btn-light"><i class="bi bi-arrow-left-square"></i> Kembali</a>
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

<script src="{{asset('app/assets/pages/writings/writings.js')}}?v={{identity()['assets_version']}}"></script>
@endsection