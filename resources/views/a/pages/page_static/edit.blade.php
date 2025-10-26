@extends('a.layouts.master')
@section('content')


<link rel="stylesheet" href="{{asset('app/assets/extensions/grapes/grapes.min.css')}}">
<link rel="stylesheet" href="{{asset('app/assets/extensions/summernote/summernote-lite.css')}}">
<script src="{{asset('app/assets/extensions/summernote/summernote-lite.js')}}"></script>
<link rel="stylesheet" href="{{asset('app/assets/extensions/input-tags/inputTags.min.css')}}">
<script src="{{asset('app/assets/extensions/input-tags/inputTags.jquery.min.js')}}"></script>

<style>
    #gjs { height: 100vh; }
    .interactive-table-wrapper button {
        padding: 4px 8px;
        margin-right: 4px;
    }
    .interactive-table-wrapper table td,
    .interactive-table-wrapper table th {
        padding: 5px;
    }
</style>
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
            <div class="row">
                <div class="col-12 col-lg-12 p-0 my-3">
                    <div id="gjs">
                        {!!$data->content!!}
                    </div>
                </div>
            </div>
            <form name="form" id="form" data-update="{{route('page-static.update',encrypt0($data->id))}}" data-index="{{route('page-static.index')}}" enctype="multipart/form-data" method="POST">
            @method('PUT')
            {{ csrf_field() }}
                <div class="row">
                    <div class="col-md-6">

                        <div class="form-group">
                            <label for="judul" class="form-label">Judul<span class="text-danger ms-0">*</span></label>
                            <input type="text" name="judul" id="judul" class="form-control" placeholder="Judul" value="{{$data->title}}" required>
                        </div>
                        <div class="form-group">
                            <label for="status" class="form-label" >Status<span class="text-danger ms-0">*</span></label>
                            <select name="status" id="status" class="form-control"  required>
                                @foreach ($status as $k =>$v )
                                        <option value="{{$k}}" {{$k==$data->status?'selected':''}}>{{$v}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="published_at" class="form-label">Waktu Publish<span class="text-danger ms-0">*</span></label>
                            <input type="datetime-local" name="published_at" id="published_at" class="form-control" placeholder="" value="{{$data->published_at}}" required>
                        </div>
                    </div>
                    <div class="col-md-6">

                        <div class="form-group d-none">
                            <label for="writer" class="form-label">Penulis<span class="text-danger ms-0">*</span></label>
                            <input type="text" name="writer" id="writer" class="form-control" placeholder="" value="">
                        </div>
                        <div class="form-group">
                            <label for="tag" class="form-label">Tag<span class="text-danger ms-0">*</span></label>
                            <input type="text" name="tag" id="tag" class="form-control" placeholder="" value="{{$data->tag}}" required>
                        </div>
                    </div>
                    <div class="col-md-12 text-end mt-3">
                        <a href="{{route('page-static.index')}}" class="btn icon icon-left btn-light"><i class="bi bi-arrow-left-square"></i> Kembali</a>
                        <button type="button" id="update" class="btn icon icon-left btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    </div>

                </div>
            </form>
    </section>
</div>

<script src="{{asset('app/assets/extensions/grapes/grapes.min.js')}}"></script>
<script src="{{asset('app/assets/extensions/grapes/block-basic.js')}}"></script>
<script src="{{asset('app/assets/extensions/grapes/grapesjs-table.min.js')}}"></script>
<script src="{{asset('app/assets/pages/page_static/page_static.js')}}?v={{identity()['assets_version']}}"></script>
@endsection